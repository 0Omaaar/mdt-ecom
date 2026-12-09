@extends('admin.inbox.index', [
    'group' => 'contact',
    'title' => 'Messages reçus',
    'description' => 'Lisez les demandes de vos clients et répondez depuis la boîte de réception.',
    'messages' => $contacts,
])
