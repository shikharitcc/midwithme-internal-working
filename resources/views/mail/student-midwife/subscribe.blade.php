<x-mail::layout>
<img src="https://midwithme-icons.s3.ap-southeast-2.amazonaws.com/logo.png" width="200px" style="display: block; margin-left: auto; margin-right: auto;" alt="Logo">

<div style="text-align: center; margin-top: 30px; padding-top: 0px; padding-right: 16px; padding-left: 16px; padding-bottom: 0px;">
    <p class="font-manrope" style="text-align: center; font-size: 25px; margin-block-start: 0; margin-block-end: 16px; color: #3C3B3B;"><strong>A mum-to-be sent you a message!</strong></p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">Congratulations you have received a connection request! Get the <strong>MidwithMe™ Care Pass</strong> to start chatting and pairing with Mums-to-be now.</p>
</div>

<x-mail::button :url="$respondUrl" color="base" buttonClass="button-respond-class font-manrope">
    Respond to connect & chat!
</x-mail::button>

<div class="star-rating">
        <p style="text-align: center">
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star active">★</span>
        </p>
</div>

<div style="text-align: center; padding-top: 0px; padding-right: 16px; padding-bottom: 16px; padding-left: 16px;">
    <p class="font-manrope" style="text-align: center; font-size: 14px; color: #3C3B3B;">
        I have been dying for an organization like this to help us because it is so incredibly difficult to be able to to recruit women. I cannot tell you how beyond grateful I am for this. It has helped so much with my stress in regard to recruiting women and the ones I have connected with have all been so lovely. I seriously cannot thank you enough, this app is perfect and just what we as students needed and mums looking to have a student needed. It is PERFECT!!!!
    </p>
    <p class="font-manrope" style="font-size: 12px; text-align: center; margin-top: 20px; margin-block-end: 4px; color: #3C3B3B;"><strong>Maddi</strong></p>
    <p class="font-manrope" style="font-size: 12px; text-align: center; color: #3C3B3B;">VIC Student Midwife</p>
</div>

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>

