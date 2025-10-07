<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("location: login.php");
}
include './conn.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Display </title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/all.css" />
</head>

<style>
    .register form table {
        width: 100%;
    }

    .register form table th {
        background: #fff;
        color: purple;
    }

    .register form table th,
    .register form table td {
        border: 2px solid #fff;
        text-align: center;
        font-size: 1.4rem;
        padding: .8rem;

    }

    .register form table td {
        color: #fff;
    }

    .register form table td img {
        width: 5rem;
    }

    .register form table td a {
        color: #fff;
        margin-left: 1rem;
        cursor: pointer;
    }
</style>

<body>
    <?php
    include('./navbar.php');
    ?>

    <section class="register">
        <form style="width: 95%;">
            <h2>display datas</h2>
            <table>
                <tr>
                    <th>image</th>
                    <th>name</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>gender</th>
                    <th>languages</th>
                    <th>password</th>
                    <th>address</th>
                    <th>options</th>

                </tr>

                <?php
                $select  = "SELECT * FROM register ";
                $selectrun  = mysqli_query($con, $select);
                while ($data  = mysqli_fetch_assoc($selectrun)) {
                    $id = $data['id'];
                ?>
                    <tr>
                        <td><img src="./upload/<?php echo $data['image'] ?>"></td>
                        <td><?php echo $data['name'] ?></td>
                        <td style="text-transform: lowercase;"><?php echo $data['email'] ?></td>
                        <td><?php echo $data['phone'] ?></td>
                        <td><?php echo $data['gender'] ?></td>
                        <td><?php echo $data['language'] ?></td>
                        <td><?php echo $data['password'] ?></td>
                        <td><?php echo $data['address'] ?></td>
                        <td>
                            <a href="del.php?id=<?php echo $id ?>" title=" Delete" class="fas fa-trash"></a>
                            <a href="" title="Update" class="fas fa-edit"></a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </table>
        </form>

    </section>

    <script src="./js/main.js"></script>
</body>

</html>