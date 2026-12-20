@php
    $statusMap = [
        'pending'    => ['label' => 'بانتظار التأكيد', 'class' => 'bg-warning-subtle text-warning'],
        'confirmed'  => ['label' => 'مؤكد',            'class' => 'bg-info-subtle text-info'],
        'processing' => ['label' => 'قيد التجهيز',     'class' => 'bg-primary-subtle text-primary'],
        'shipped'    => ['label' => 'تم الشحن',        'class' => 'bg-primary-subtle text-primary'],
        'delivered'  => ['label' => 'تم التوصيل',      'class' => 'bg-success-subtle text-success'],
        'cancelled'  => ['label' => 'ملغي',            'class' => 'bg-danger-subtle text-danger'],
    ];
    $st = $statusMap[$status] ?? ['label' => $status, 'class' => 'bg-secondary-subtle text-secondary'];
@endphp
<span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
