<h2 style="text-align:center;">Create Account</h2>

<div style="display:flex; justify-content:center; margin-top:30px;">

<form action="index.php?page=sign-in" method="POST" 
      style="width:300px; padding:25px; border:1px solid #ddd; border-radius:10px; background:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

    <div style="margin-bottom:15px;">
        <label>Name</label>
        <input type="text" name="name" 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Email</label>
        <input type="email" name="email" 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Phone</label>
        <input type="text" name="phone" 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Password</label>
        <input type="password" name="password" 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
    </div>

    <button type="submit" name="register"
    style="width:100%; padding:10px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer;">
        Register
    </button>

    <p style="text-align:center; margin-top:15px;">
        Already have an account? 
        <a href="index.php?page=login">Login</a>
    </p>

</form>

</div>