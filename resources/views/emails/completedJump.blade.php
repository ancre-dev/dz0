@component('mail::message')
# Introduction

Hi {{ $jumper }}

Congratulations, You have succesfully completed a Tandem Skydive at the Grand Canyon! 

Click on the below to get your certificate

@component('mail::button', ['url' => ''])
Get Certificate
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent