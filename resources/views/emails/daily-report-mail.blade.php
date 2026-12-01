<x-mail::message>
# Daily Report @ {{ $reportDate }} {{ $time }}

Attached is the ActiveOne Daily Order Report for {{ $reportDate }}, covering midnight to {{ ['0830' => '8:30 AM', '1300' => '1:00 PM', '1700' => '5:00 PM'][$time] }} Philippine time.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>