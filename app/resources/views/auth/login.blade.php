@extends('layouts.app')

@section('content')
    <section class="section-login">
    <form method="post" action="{{ route('auth.send') }}">
        <fieldset>
            <label for="email-login" >E-mail</label>
            @csrf
            <input type="email" name="email-login" id="email-login" placeholder="digite seu e-mail" {{$email ?? ''}}">
        </fieldset>

        <fieldset>
            <label for="password-login">Password</label>
            @csrf
            <input type="password" name="password" id="password-login" placeholder="Digite sua senha" value="{{$pass ?? ''}}">
        </fieldset>
        <button type="submit">Enviar</button>
    </form>
    </section>
@endsection
