<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email=$_POST["email"];
    $pass=$_POST["password"];
    $sql=$conn->prepare("select password from user where email=?");
    $sql->bind_param("s",$email);
    $sql->execute();
    $sql->bind_param($password);
    $sql->fetch();
    if($sql->execute()){
        $_SESSION["name"]=[name];
        header("Location: dashboard.php");
    }
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo "<script> alert ('Invalid Format')</script>";

    }
    if(password_verify($pass!=$password)){
        echo "<script> alert ('Incorrect Password')</script>";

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
        <header class="text-center mt-5 mb-4">
            <h2>Login With Us!</h2>
        </header>
        <main>
            <div
                class="container col-7 border rounded shadow"
            >
                <form action="login.php" method="post">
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
                    <center>
                        <button type="submit">Login</button>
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
