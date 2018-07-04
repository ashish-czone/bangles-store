@can('accessRule', [\Czone\Core\Contact\Models\ContactSubmission::class, \Czone\Core\Contact\ContactConstants::PERM_CONTACTS_CONFIG])
    {!! BsForm::textarea('settings[contact.receive_emails]', 'Receive Emails', config('contact.receive_emails')) !!}
@endcan