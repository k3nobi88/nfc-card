<x-mail::message>
# You're Invited to Join {{ $companyName }}!

Hello,

You've been invited to join **{{ $companyName }}** as a **{{ ucfirst($role) }}** on NFC Connect.

With NFC Connect, you can manage your digital business card, update your professional profile, and share your contact information easily.

<x-mail::button :url="$acceptUrl">
Accept Invitation
</x-mail::button>

This invitation expires on **{{ $expiresAt }}**.

If you weren't expecting this invitation, you can safely ignore this email.

Thanks,<br>
**The NFC Connect Team**
</x-mail::message>
