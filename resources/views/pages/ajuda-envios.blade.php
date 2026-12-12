@extends('layouts.app')

@section('title', 'Política de Envios e Entregas | DFP Interiores')

@push('scripts')
<script src="/assets/vue/cookies.js"></script>
<script src="/assets/modulos/ajuda.js"></script>
@endpush

@section('content')
@verbatim
<div class="container breadcrumb">
    <div>
        <a href="/">Início</a>
        <a href="/">Ajuda</a>
        <h1>Política de Envios e Entregas</h1>
    </div>
    <div class="actions"></div>
</div>

<div class="container">
    <div class="row">
        <div class="col-sm-12">

            <h2>1. Zona de entrega</h2>
            <p>A DFP Interiores conclui encomendas online com entrega ao domicílio
            <b>em Portugal continental</b>. Não são realizadas entregas para fora de Portugal.</p>
            <p>Açores e Madeira: a encomenda <b>não fica concluída neste checkout</b>.
            O custo real (0,00 € ou o valor então indicado) e o prazo real são confirmados
            por e-mail, <b>antes do pagamento</b>, através de
            <a href="mailto:contacto@dfpinteriores.com">contacto@dfpinteriores.com</a>.</p>

            <h2>2. Prazos de entrega</h2>
            <p>Para os artigos em stock no armazém de Vendas Novas, com entrega em Portugal continental:</p>
            <ul>
                <li><b>Preparação da encomenda:</b> 1 dia útil, a contar da confirmação do pagamento por transferência.</li>
                <li><b>Transporte:</b> até 2 dias úteis.</li>
            </ul>
            <p style="font-size:16px;">
                <b>Entrega em 1 a 3 dias úteis após a confirmação do pagamento (preparação: 1 dia útil).</b>
            </p>
            <p>Este prazo não se aplica a artigos que não estejam fisicamente nesse armazém.
            Esses artigos não são vendidos com a menção «1 a 3 dias» e não podem ser adicionados ao carrinho.</p>

            <h2>3. Custos de envio</h2>
            <p><b>Envio gratuito em Portugal continental</b>, sem valor mínimo de encomenda.
            O custo de transporte apresentado antes da finalização da compra é
            sempre <b>0,00 €</b>. Não é acrescentado qualquer custo de preparação ou de transportadora no pagamento.</p>

            <h2>4. Receção da encomenda</h2>
            <p>No momento da entrega, o cliente deve verificar o estado da embalagem e dos
            artigos. Caso detete danos, deve recusar a entrega ou registar a ocorrência no
            documento de transporte e contactar-nos de imediato para
            <a href="mailto:contacto@dfpinteriores.com">contacto@dfpinteriores.com</a>.</p>

            <h2>5. Entregas falhadas</h2>
            <p>Se não for possível concluir a entrega por ausência do destinatário ou dados
            de morada incorretos, a transportadora efetuará novo contacto para reagendamento.
            Após tentativas de entrega sem sucesso, a encomenda regressa aos nossos armazéns
            e a DFP Interiores contactará o cliente para nova expedição.</p>

            <h2>6. Contacto</h2>
            <p>Para qualquer questão sobre a sua entrega:
            <a href="mailto:contacto@dfpinteriores.com">contacto@dfpinteriores.com</a> ·
            <a href="tel:+351912026453">+351 912 026 453</a> (chamada para a rede móvel nacional).</p>

        </div>
    </div>
</div>
@endverbatim
@endsection
