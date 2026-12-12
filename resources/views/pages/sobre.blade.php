@extends('layouts.app')

@section('title', 'Sobre a loja | DFP Interiores')

@section('content')
@verbatim
<div class="container breadcrumb">
    <div>
        <a href="/">Início</a>
        <h1>Sobre a loja</h1>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h2>Quem vende</h2>
            <p>
                A loja <b>https://dfpinteriores.com</b> é explorada por
                <b>DFP Interiores, Unipessoal Lda</b>, NIF 504074571, com sede na
                Rua José Francisco Fragoso, n.º 45, 7080-035 Vendas Novas, Portugal.
                Contacto: <a href="mailto:contacto@dfpinteriores.com">contacto@dfpinteriores.com</a>
                · <a href="tel:+351912026453">+351 912 026 453</a>.
            </p>

            <h2>De onde enviamos</h2>
            <p>
                Os artigos marcados como em stock saem do armazém em Vendas Novas.
                Só esses artigos podem ser comprados online com entrega em
                <b>1 a 3 dias úteis em Portugal continental</b>, após confirmação
                da transferência bancária. O envio custa <b>0,00 €</b>.
            </p>
            <p>
                Um artigo sem stock nesse armazém não entra no carrinho e não é
                anunciado com esse prazo. Açores e Madeira não são concluídos no
                checkout: o prazo e o custo são confirmados por e-mail antes do pagamento.
            </p>

            <h2>Pagamento</h2>
            <p>
                O único meio de pagamento da loja online é a transferência bancária
                para a conta da DFP Interiores, Unipessoal Lda. Os dados da conta
                aparecem depois de validar a encomenda.
            </p>
        </div>
    </div>
</div>
@endverbatim
@endsection
