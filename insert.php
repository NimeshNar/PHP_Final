<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $dname = $_POST["dname"];
    $dcategory = $_POST["dcategory"];
    $food_type = $_POST["food_type"];
    $price = $_POST["price"];
    $adate = $_POST["adate"];
    $desc = $_POST["desc"];

    $sql = $conn->prepare("insert into menu(dish_name,category,food_type,price,available_date,description) values(?,?,?,?,?,?)");
    $sql -> bind_param('sssdss',$dname,$dcategory,$food_type,$price,$adate,$desc);

    if($sql->execute()){
        header("Location:dashboard.php");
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
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h1 class="text-center">Insert Menu!</h1>
            <div class="container col-6 my-4 py-4 rounded shadow">
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dcategory"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="form-check">
                    <label class="form-check-label">
                        <input
                            class="form-check-input"
                            name="food_type"
                            id="Veg"
                            type="radio"
                            value="Veg"
                            aria-label="Text for screen reader"
                        />Veg
                    </label>
                </div>
                <div class="form-check">
                    <label class="form-check-label">
                        <input
                            class="form-check-input"
                            name="food_type"
                            id="Non-veg"
                            type="radio"
                            value="Non-veg"
                            aria-label="Text for screen reader"
                        />Non-veg
                    </label>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input
                        type="number"
                        class="form-control"
                        name="price"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Available Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="adate"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <textarea class="form-control" name="desc" id="" rows="3"></textarea>
                </div>
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>
                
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
