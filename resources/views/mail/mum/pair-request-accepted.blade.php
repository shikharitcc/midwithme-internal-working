<x-mail::layout>
<img src="https://midwithme-icons.s3.ap-southeast-2.amazonaws.com/logo.png" width="200px" style="display: block; margin-left: auto; margin-right: auto;" alt="Logo">

<div style="text-align: center; margin-top: 30px; padding-top: 0px; padding-right: 16px; padding-left: 16px; padding-bottom: 0px;">
    <p class="font-manrope" style="text-align: center; font-size: 25px; margin-block-start: 0; margin-block-end: 16px; color: #3C3B3B;"><strong>Your pair request has been accepted!</strong></p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">This is exciting! {{ $studentMidwifeUser->primary_name }} has accepted your pair request. You may now continue your chats and share your checklist with this student midwife.</p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">You can unpair with this student midwife by visiting their profile.</p>
</div>

<x-mail::button :url="$respondUrl" color="base" buttonClass="button-respond-class font-manrope">
    Send them a message
</x-mail::button>

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>

