<x-mail::layout>
<img src="https://midwithme-icons.s3.ap-southeast-2.amazonaws.com/logo.png" width="200px" style="display: block; margin-left: auto; margin-right: auto;" alt="Logo">

<div style="text-align: center; margin-top: 30px; padding-top: 0px; padding-right: 16px; padding-left: 16px; padding-bottom: 0px;">
    <p class="font-manrope" style="text-align: center; font-size: 25px; margin-block-start: 0; margin-block-end: 16px; color: #3C3B3B;"><strong>A mum-to-be sent you a pair request!</strong></p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">This is exciting! You have received a pair request from {{ $mumUser->primary_name }}! Accept it now to start your journey together.</p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">You can unpair with this mums-to-be by going to their profile.</p>
</div>

<x-mail::button :url="$respondUrl" color="base" buttonClass="button-respond-class font-manrope">
    Respond to pair request
</x-mail::button>

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>

