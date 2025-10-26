{{--
    Ha csak bejelentkezett felhasználónak szabad látnia a form-ot,
    akkor el kell helyezni egy @auth logikába és felhívást
    közzé tenni a bejelentkezésre!

    Ezt a form-ot univerzálisnak szánom, tehát a főoldal mellett
    felhasználhatod a Kapcsolat menüben is, ha szeretnéd.

    Javasolj módosításokat a struktúrájába, ha szükséges.
--}}
<form action="{{route('fooldal.store')}}" method="POST">
    @csrf
    @if(Session::has('success'))
        {{Session::get('success')}}
    @elseif(Session::has('failed'))
        {{Session::get('failed')}}
    @endif
    <div class="mb-3">
        <label for="name" class="form-label d-none">Név</label>
        <input type="text" class="form-control form-control-md rounded-0" name="name" id="name" placeholder="Név">
        {!!$errors->first("name")!!}
    </div>
    <div class="mb-3">
        <label for="email" class="form-label d-none">Email</label>
        <input type="text" class="form-control form-control-md rounded-0" name="email" id="email" placeholder="Email">
        {!!$errors->first("email") !!}
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label d-none">Telefon</label>
        <input type="text" class="form-control form-control-md rounded-0" name="phone" id="phone" placeholder="Telefon">
        {!!$errors->first("phone") !!}
    </div>
    <div class="mb-3">
        <label for="subject" class="form-label d-none">Tárgy</label>
        <input type="text" class="form-control form-control-md rounded-0" name="subject" id="subject" placeholder="Tárgy">
        {!!$errors->first("subject") !!}
    </div>
    <div class="mb-3">
        <textarea class="form-control form-control-md rounded-0" style="height:150px;" name="message" id="message" placeholder="Üzenet"></textarea>
        {!!$errors->first("message") !!}
    </div>
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-md rounded-0">Küldés</button>
    </div>
</form>
