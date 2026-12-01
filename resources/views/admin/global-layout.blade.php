@extends('layouts.admin')
@section('title', 'Global Layout')
@section('heading', 'Global Layout')
@section('content')
<div class="card">
    <div class="card-head"><div><h2>Global Layout</h2><p>Customize the header and footer shared across the website.</p></div></div>
    <div class="table-wrap"><table>
        <tr><th>Layout</th><th></th></tr>
        @foreach(['header' => 'Header', 'footer' => 'Footer'] as $component => $label)
        <tr><td><b>{{ $label }}</b></td><td class="row-actions"><a class="button secondary" href="{{ url('/dashboard/site/'.$component) }}">Customizer</a></td></tr>
        @endforeach
    </table></div>
</div>
@endsection
