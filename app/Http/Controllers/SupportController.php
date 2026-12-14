<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\CustomerNotification;
use App\Models\Notification;
use App\Models\SupportMessage;
use App\Models\SupportThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    public function index(Request $request, ?SupportThread $thread = null)
    {
        $staff = $this->isStaffRoute($request);
        if ($thread) {
            $this->authorizeThread($request, $thread);
        }

        $readColumn = $staff ? 'staff_read_id' : 'customer_read_id';
        $unread = fn ($query) => $query->where('from_staff', !$staff)
            ->whereColumn('support_messages.id', '>', 'support_threads.' . $readColumn);
        $query = SupportThread::with('user:id,name')
            ->when(!$staff, fn ($query) => $query->where('user_id', $request->user()->id))
            ->withCount(['messages as unread_count' => $unread]);

        if ($staff) {
            $search = $request->query('q');
            $search = is_string($search) ? mb_substr(trim($search), 0, 120) : '';
            $state = $request->query('state', 'all');
            $state = in_array($state, ['open', 'unread', 'resolved'], true) ? $state : 'all';
            $sort = $request->query('sort', 'priority');
            $sort = in_array($sort, ['recent', 'oldest'], true) ? $sort : 'priority';

            $query->when($search !== '', fn ($query) => $query->where(fn ($match) => $match
                ->where('subject', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"))))
                ->when($state === 'open', fn ($query) => $query->whereNull('resolved_at'))
                ->when($state === 'resolved', fn ($query) => $query->whereNotNull('resolved_at'))
                ->when($state === 'unread', fn ($query) => $query->whereHas('messages', $unread))
                ->when($sort === 'priority', fn ($query) => $query->orderByRaw('resolved_at is null desc'));
            $direction = $sort === 'oldest' ? 'asc' : 'desc';
            $threads = $query->orderBy('updated_at', $direction)->orderBy('id', $direction)->paginate(20);
            $filters = array_filter(
                ['q' => $search, 'state' => $state === 'all' ? null : $state, 'sort' => $sort === 'priority' ? null : $sort],
                fn ($value) => $value !== null && $value !== ''
            );
            $threads->appends($filters);
            $explicitThread = $thread !== null;
            $thread ??= $threads->getCollection()->first();
            $thread?->loadMissing('user:id,name');
            $prefix = 'admin.support';
            $data = compact('threads', 'thread', 'staff', 'prefix', 'explicitThread', 'filters', 'search', 'state', 'sort');
            $view = $request->header('X-MDT-Inbox') === '1' ? 'admin.support.inbox' : 'admin.support.index';

            return response()->view($view, $data)->header('Cache-Control', 'private, no-store');
        }

        $threads = $query->orderByRaw('resolved_at is null desc')->latest('updated_at')->orderByDesc('id')->paginate(20);
        $layout = 'base';
        $prefix = 'support';
        $categories = Category::all();
        $cart = Cart::where('user_id', $request->user()->id)->first();

        return view('support.index', compact('threads', 'thread', 'staff', 'layout', 'prefix', 'categories', 'cart'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['subject' => 'required|string|max:120'] + $this->messageRules());
        $thread = $this->persistMessage($request, $data, null);

        return redirect()->route('support.show', $thread);
    }

    public function send(Request $request, SupportThread $thread)
    {
        $this->authorizeThread($request, $thread);
        $data = $request->validate($this->messageRules());
        $this->persistMessage($request, $data, $thread);

        if ($request->expectsJson()) {
            return response()->json(['saved' => true], 201);
        }

        return back();
    }

    public function updates(Request $request, SupportThread $thread)
    {
        $this->authorizeThread($request, $thread);
        $after = $request->validate(['after' => 'nullable|integer|min:0'])['after'] ?? 0;
        $staff = $this->isStaffRoute($request);
        $messages = $thread->messages()->where('id', '>', $after)->oldest('id')->limit(100)->get();

        return response()->json([
            'messages' => $messages->map(fn (SupportMessage $message) => [
                'id' => $message->id,
                'mine' => $message->from_staff === $staff,
                'body' => $message->body,
                'image' => $message->image_path ? route('support.attachment', $message) : null,
                'date' => $message->created_at?->timezone('Africa/Casablanca')->format('d/m · H:i'),
            ]),
            'otherReadId' => (int) ($staff ? $thread->customer_read_id : $thread->staff_read_id),
            'typing' => !$thread->resolved_at && Cache::has($this->typingKey($thread, !$staff)),
            'resolved' => $thread->resolved_at !== null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function read(Request $request, SupportThread $thread)
    {
        $this->authorizeThread($request, $thread);
        $through = $request->validate(['through' => 'required|integer|min:1'])['through'];
        $staff = $this->isStaffRoute($request);
        $lastReceived = $thread->messages()->where('from_staff', !$staff)->where('id', '<=', $through)->max('id');
        if ($lastReceived) {
            $column = $staff ? 'staff_read_id' : 'customer_read_id';
            SupportThread::whereKey($thread->id)->where($column, '<', $lastReceived)->update([
                $column => $lastReceived,
                'updated_at' => DB::raw('updated_at'),
            ]);
        }

        return response()->noContent();
    }

    public function typing(Request $request, SupportThread $thread)
    {
        $this->authorizeThread($request, $thread);
        if (!$thread->resolved_at) {
            Cache::put($this->typingKey($thread, $this->isStaffRoute($request)), true, now()->addSeconds(8));
        }

        return response()->noContent();
    }

    public function resolve(Request $request, SupportThread $thread)
    {
        abort_unless($this->isStaffRoute($request), 403);
        DB::transaction(function () use ($thread) {
            $current = SupportThread::lockForUpdate()->findOrFail($thread->id);
            if (!$current->resolved_at) {
                $current->update(['resolved_at' => now()]);
                $this->notifyCustomer($current, 'Votre demande a été résolue.');
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['resolved' => true]);
        }

        return back()->with('success', 'Conversation marquée comme résolue.');
    }

    public function attachment(Request $request, SupportMessage $message)
    {
        abort_unless($request->user()->type === 'admin' || (int) $message->thread->user_id === (int) $request->user()->id, 404);
        $disk = Storage::disk('local');
        abort_unless($message->image_path && $disk->exists($message->image_path), 404);

        return $disk->response($message->image_path, null, [
            'Content-Type' => $message->image_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function messageRules(): array
    {
        return [
            'body' => 'nullable|required_without:image|string|max:3000',
            'image' => 'nullable|required_without:body|file|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:max_width=6000,max_height=6000',
        ];
    }

    private function persistMessage(Request $request, array $data, ?SupportThread $thread): SupportThread
    {
        $staff = $this->isStaffRoute($request);
        $attachment = $request->file('image');
        $disk = Storage::disk('local');
        $path = $attachment ? $disk->putFile('support', $attachment, 'private') : null;
        if ($attachment && !$path) {
            abort(503, 'La pièce jointe n’a pas pu être enregistrée.');
        }

        try {
            $saved = DB::transaction(function () use ($request, $data, $thread, $staff, $path, $attachment) {
                $current = $thread ? SupportThread::lockForUpdate()->findOrFail($thread->id) : SupportThread::create([
                    'user_id' => $request->user()->id,
                    'subject' => $data['subject'],
                ]);
                abort_if($current->resolved_at, 409, 'Cette conversation est résolue.');

                $current->messages()->create([
                    'from_staff' => $staff,
                    'body' => $data['body'] ?? null,
                    'image_path' => $path,
                    'image_type' => $attachment?->getMimeType(),
                ]);
                $current->touch();
                if ($staff) {
                    $this->notifyCustomer($current, 'Nouvelle réponse de l’assistance.');
                } else {
                    Notification::create([
                        'subject' => 'new-support',
                        'subject_id' => $current->id,
                        'content' => 'Nouveau message · ' . $current->subject,
                    ]);
                }

                return $current;
            });
        } catch (\Throwable $exception) {
            if ($path) {
                $disk->delete($path);
            }
            throw $exception;
        }

        Cache::forget($this->typingKey($saved, $staff));

        return $saved;
    }

    private function notifyCustomer(SupportThread $thread, string $content): void
    {
        CustomerNotification::create([
            'user_id' => $thread->user_id,
            'kind' => 'support',
            'subject_id' => $thread->id,
            'content' => $content,
        ]);
    }

    private function isStaffRoute(Request $request): bool
    {
        return $request->routeIs('admin.support.*') && $request->user()->type === 'admin';
    }

    private function authorizeThread(Request $request, SupportThread $thread): void
    {
        abort_unless($this->isStaffRoute($request) || (int) $thread->user_id === (int) $request->user()->id, 404);
    }

    private function typingKey(SupportThread $thread, bool $staff): string
    {
        return 'support-typing:' . $thread->id . ':' . ($staff ? 'staff' : 'customer');
    }
}
