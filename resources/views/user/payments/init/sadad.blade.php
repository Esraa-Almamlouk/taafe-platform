<h2>donate using sadad</h2>
<form method="post" action="{{ route('payments.init') }}">
    @csrf
    <input type="hidden" name="fundraiser_id" value="{{ $fundraiser->id }}">
    <input type="hidden" name="payment_method" value="sadad">
    <input type="text" name="mobile_number"  placeholder="Enter Mobile Number" required>
    <input type="text" name="birth_year"  placeholder="Enter birth year" required>
    <input type="text" name="amount"  placeholder="Enter donation amount" required>
    <input type="submit" value="Donate">
</form>
