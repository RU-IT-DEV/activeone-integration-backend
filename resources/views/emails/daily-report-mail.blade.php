<x-mail::message>
# Daily Report @ {{ $reportDate }} {{ $time }}

Attached is the ActiveOne Daily Order Report for {{ $reportDate }}, covering midnight to {{ $time }} Philippine time.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>