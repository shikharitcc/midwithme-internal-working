<x-mail::layout>
<img src="https://midwithme-icons.s3.ap-southeast-2.amazonaws.com/logo.png" width="200px" style="display: block; margin-left: auto; margin-right: auto;" alt="Logo">

<div style="text-align: center; margin-top: 30px; padding-top: 0px; padding-right: 16px; padding-left: 16px; padding-bottom: 0px;">
    <p class="font-manrope" style="text-align: center; font-size: 25px; margin-block-start: 0; margin-block-end: 16px; color: #3C3B3B;"><strong>A student has replied to your connection request!</strong></p>
    <p class="font-manrope" style="margin-top: 8px; text-align: center; font-size: 14px; color: #3C3B3B;">Congratulations, {{ $studentMidwifeUser->primary_name }} has replied to your connection request! You can now respond and start get to know each other.</p>
</div>

<x-mail::button :url="$respondUrl" color="base" buttonClass="button-respond-class font-manrope">
    Respond to connect & pair!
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
        I have really enjoyed my ability to connect with women through a passive non-judgemental place, it leaves the pressure of on the spot asking and really allows for connection, especially because it's on the woman's [Mums-to-be] terms.
    </p>
    <p class="font-manrope" style="font-size: 12px; text-align: center; margin-top: 20px; margin-block-end: 4px; color: #3C3B3B;"><strong>Nikki</strong></p>
    <p class="font-manrope" style="font-size: 12px; text-align: center; color: #3C3B3B;">TAS Student Midwife</p>
</div>

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>

