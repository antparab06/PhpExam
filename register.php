<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $password=password_hash($_POST["password"],PASSWORD_BCRYPT);
    $mobile_no=$_POST["mobile_no"];
    $dob=$_POST["dob"];
    $food_preferences=$_POST["food_preferences"];
    $city=$_POST["city"];
    $address=$_POST["address"];
    $sql=$conn->prepare("insert into user(name,email,password,mobile_no,dob,food_preferences,city,address)values(?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssissss",$name,$email,$password,$mobile_no,$dob,$food_preferences,$city,$address);
    if($sql->execute()){
        header("Location:login.php");
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header class="text-center mb-4 mt-5">
           <h3>Login with us!</h3>
        </header>
        <main>
            <div
                class="container col-7 border rounded shadow my-5 p-5"
            >
                <form action="register.php" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="text"
                            class="form-control"
                            name="password"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile no:</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile_no"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">DOB</label>
                        <input
                            type="date"
                            class="form-control"
                            name="dob"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Preference</label>
                        <select
                            class="form-select form-select-lg"
                            name="food_preferences"
                            id=""
                        >
                            <option selected></option>
                            <option value="veg">Veg</option>
                            <option value="non-veg">Non-Veg</option>
                            
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected></option>
                            <option value="mumbai">Mumbai</option>
                            <option value="pune">Pune</option>
                            <option value="nashik">Nashik</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                   <center> <button type="submit">
                        Submit
                    </button>
                    </center>                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
