<form action="{{ route('branches.store') }}"
      method="POST">

@csrf

<input type="text"
       name="branch_code"
       placeholder="Branch Code"
       class="form-control mb-2">

<input type="text"
       name="name"
       placeholder="Branch Name"
       class="form-control mb-2">

<input type="text"
       name="city"
       placeholder="City"
       class="form-control mb-2">

<input type="text"
       name="phone"
       placeholder="Phone"
       class="form-control mb-2">

<button class="btn btn-success">
    Save Branch
</button>

</form>