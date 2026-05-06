<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Новая заявка</title>
</head>
<body>
<h2>Новая заявка с сайта Гид агентств в ОАЭ</h2>

<p><strong>Имя:</strong> {{ $lead->name }}</p>
<p><strong>Телефон:</strong> {{ $lead->phone }}</p>
@if($lead->email)
    <p><strong>Email:</strong> {{ $lead->email }}</p>
@endif
@if($lead->agency_name)
    <p><strong>Агентство:</strong> {{ $lead->agency_name }}</p>
@endif
@if($lead->message)
    <p><strong>Сообщение:</strong> {{ $lead->message }}</p>
@endif

<hr>
<p>IP: {{ $lead->ip }}</p>
<p>User Agent: {{ $lead->user_agent }}</p>
<p>Время: {{ $lead->created_at }}</p>

<hr>
<p><a href="{{ config('app.url') }}/admin/leads/{{ $lead->id }}">Посмотреть заявку в админке</a></p>
</body>
</html>
