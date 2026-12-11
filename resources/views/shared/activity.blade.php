<details class="mdt-activity" data-activity-feed="{{ route($activityPrefix . '.index') }}" data-activity-read="{{ route($activityPrefix . '.read') }}">
    <summary class="{{ $activityPrefix === 'admin.activity' ? 'admin-topbar-button' : 'store-icon' }}" aria-label="Notifications">
        <i class="{{ $activityPrefix === 'admin.activity' ? 'ft-bell' : 'far fa-bell' }}" aria-hidden="true"></i>
        <span class="mdt-activity-count" data-activity-count hidden></span>
    </summary>
    <div class="mdt-activity-panel">
        <header><h2>Notifications</h2><button type="button" data-activity-seen disabled>Tout marquer comme lu</button></header>
        <div class="mdt-activity-list" data-activity-list><p>Chargement…</p></div>
    </div>
</details>
