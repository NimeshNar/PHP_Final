<?php

include 'db.php';

$result = $conn->query("select * from menu");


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
        <header>
            <nav
                class="navbar navbar-expand-sm navbar-dark bg-dark"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Restaurant Menu Management</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Hello!, <?=$_SESSION["name"]?>
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="insert.php">Insert</a>
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <div
                class="container my-4 py-4"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NAME</th>
                                <th scope="col">CATEGORY</th>
                                <th scope="col">FOOD TYPE</th>
                                <th scope="col">PRICE</th>
                                <th scope="col">DATE</th>
                                <th scope="col">DESCRIPTION</th>
                                <th scope="col">ACTION</th>
                                <th scope="col">ACTION</th>
                            </tr>
                        </thead>
                        <?php while($row=$result->fetch_assoc()) { ?>
                        <tbody>
                            <tr class="">
                                <td scope="row"><?= $row['id']?></td>
                                <td scope="row"><?= $row['dish_name']?></td>
                                <td scope="row"><?= $row['category']?></td>
                                <td scope="row"><?= $row['food_type']?></td>
                                <td scope="row"><?= $row['price']?></td>
                                <td scope="row"><?= $row['available_date']?></td>
                                <td scope="row"><?= $row['description']?></td>
                                <td scope="row"><a
                                    name="edit"
                                    id=""
                                    class="btn btn-success"
                                    href="edit.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td scope="row"><a
                                    name="delete"
                                    id=""
                                    class="btn btn-danger"
                                    href="delete.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                            </tr>
                        </tbody>
                        <?php } ?>
                    </table>
                </div>
                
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
