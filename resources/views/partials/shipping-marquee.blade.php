@php
    $items = [
        ['icon' => 'icon-Truck', 'html' => '<strong>Portes grátis</strong> em Portugal continental'],
        ['icon' => 'icon-Package', 'html' => 'Entrega em <strong>1 a 3 dias úteis</strong> após confirmação do pagamento'],
        ['icon' => 'icon-Location', 'html' => 'Açores e Madeira — <strong>prazo confirmado por e-mail</strong> antes do pagamento'],
    ];
@endphp
<div class="dfp-shipping-marquee" role="region" aria-label="Portes grátis em Portugal continental">
    <div class="dfp-shipping-marquee__track">
        @foreach ([false, true] as $clone)
            <div class="dfp-shipping-marquee__group" @if ($clone) aria-hidden="true" @endif>
                @for ($r = 0; $r < 4; $r++)
                    @foreach ($items as $item)
                        <span class="dfp-shipping-marquee__item">
                            <i class="dfp-shipping-marquee__icon icon {{ $item['icon'] }}" aria-hidden="true"></i>
                            <span>{!! $item['html'] !!}</span>
                        </span>
                        <span class="dfp-shipping-marquee__sep" aria-hidden="true">·</span>
                    @endforeach
                @endfor
            </div>
        @endforeach
    </div>
</div>
