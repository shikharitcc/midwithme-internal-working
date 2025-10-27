<x-mail::layout>
<img src="https://midwithme-icons.s3.ap-southeast-2.amazonaws.com/logo.png" width="200px" style="display: block; margin-left: auto; margin-right: auto;" alt="Logo">

<div style="text-align: center; margin-top: 30px; padding-top: 0px; padding-right: 16px; padding-left: 16px; padding-bottom: 0px;">
    <p class="font-manrope" style="text-align: center; font-size: 25px; margin-block-start: 0; margin-block-end: 16px; color: #3C3B3B;"><strong>A paired mum-to-be just updated their pregnancy checklist.</strong></p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">{{ $mumUser->primary_name }} just updated their pregnancy checklist! Check it out and stay informed on their progress.</p>
</div>

<x-mail::button :url="$respondUrl" color="base" buttonClass="button-respond-class font-manrope">
    View checklist
</x-mail::button>

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>

