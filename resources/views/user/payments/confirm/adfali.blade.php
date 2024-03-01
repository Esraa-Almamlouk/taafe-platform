<h2>confirm payment</h2>
<form action="{{ route('payments.confirm') }}" method="post">
    @csrf
    <input type="hidden" name="user_id" value="{{ $user_id }}">
    <input type="hidden" name="fundraiser_id" value="{{ $fundraiser_id }}">
    <input type="hidden" name="payment_method" value="adfali">
    <input type="hidden" name="processId" value="{{ $processId }}">
    <input type="text" name="amount" value="{{ $amount }}">

    <input type="text" name="code" placeholder="Enter OTP code" required>
    <input type="submit" value="Confirm">

</form>