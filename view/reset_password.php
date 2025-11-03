<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resetear Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-xl-5 col-lg-5 col-md-6 col-sm-9 col-12">
                <div class="card">
                    <div class="card-header bg bg-primary">
                        <p class="h4 text-white">Reset Password</p>
                    </div>

                    <form action="../app/logicamail.php" method="POST">
                        <div class="card-body">
                            <?php
                            if (isset($_SESSION['response'])) {
                            ?>
                                <div class="alert alert-<?= $_SESSION['type'] ?>">
                                    <?php
                                    echo $_SESSION['response'];
                                    ?>
                                </div>
                            <?php
                                unset($_SESSION['response']);
                                unset($_SESSION['type']);
                            }

                            if (isset($_SESSION['email'])) {
                                $oldEmail = $_SESSION['email'];
                                unset($_SESSION['email']);
                            } else {
                                $oldEmail = '';
                            }
                            ?>

                            <div class="form-group">
                                <label for="email" class="form-label">Escriba su email</label>
                                <input type="email" name="email" id="email" class="form-control" value="<?= $oldEmail ?>">
                            </div>
                        </div>

                        <div class="card-footer">
                            <button class="btn btn-primary" name="send">Enviar</button>
                            <button type="reset" class="btn btn-danger" name="login">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>