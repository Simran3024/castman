<p><strong>Name:</strong> {{ $data['form_name'] }}</p>
<p><strong>Email:</strong> {{ $data['form_email'] }}</p>
@if(!empty($data['form_phone']))<p><strong>Phone:</strong> {{ $data['form_phone'] }}</p>@endif
@if(!empty($data['form_company']))<p><strong>Company:</strong> {{ $data['form_company'] }}</p>@endif
@if(!empty($data['form_address']))<p><strong>Address:</strong> {{ $data['form_address'] }}</p>@endif
@if(!empty($data['form_message']))<p><strong>Message:</strong><br>{!! nl2br(e($data['form_message'])) !!}</p>@endif
@if($referrer)<p><small>This form was submitted from: {{ $referrer }}</small></p>@endif
