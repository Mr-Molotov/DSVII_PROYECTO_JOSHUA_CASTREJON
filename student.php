<?php session_start();


include_once 'database.php';
if (!isset($_SESSION['user'])||$_SESSION['role']!='Teacher') {
  # code...
  header('Location:./logout.php');
}
?>
<?php

$sid =$fname =$lname = $classroom = $dob = $gender = $address = $parent=" ";


if(isset($_GET['update'])){
  $update = "SELECT * FROM student WHERE sid='".$_GET['update']."'";
  $result = $conn->query($update);

  if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
      $sid = $row['sid'];
      $fname = $row['fname'];
      $lname = $row['lname'];
      $classroom = $row['classroom'];
      $email = $row['email'];
      $dob = date_format(new DateTime($row['bday']),'Y-m-d');
                //echo $dob;
      $gender = $row['gender'];
      $address = $row['address'];
      $parent=$row['parent'];

    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> Dashboard</title><link rel="icon" href="../img/favicon2.png">
  <?php include_once 'header.php'; ?>
</head>

<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <?php include_once 'sidebar.php'; ?>

      </div>

      <?php include_once 'nav-menu.php'; ?>
      <div class="right_col" role="main">
        <div class="row">
          <div class="col-md-3">
            <div class="x_panel">
              <div class="x_title">
                <h2><?php echo (isset($_GET['update']))?"Act. Estudiante":"Añadir Estudiante"; ?></h2>
                <ul class="nav navbar-right panel_toolbox">
                  <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                  </li>
                  <li><a class="close-link"><i class="fa fa-close"></i></a>
                  </li>
                </ul>
                <div class="clearfix"></div>
              </div>
              <div class="x_content">

                <?php if (!isset($_GET['update'])) {
                  if (isset($_POST['submit'])) {
                    $sid = $_POST['sid'];
                    $fname = $_POST['fname'];
                    $lname = $_POST['lname'];
                    $email = $_POST['email'];
                    $classroom = $_POST['classroom'];

                    $dob = date_format(new DateTime($_POST['dob']),'Y-m-d');
                //echo $dob;
                    $gender = $_POST['gender'];
                    $address = $_POST['address'];
                    $parent=" ";
                    if(isset($_POST['parent'])){
                      $parent = $_POST['parent'];}
                      try {
                        $sql = "INSERT INTO student (sid,fname,lname,bday,address,gender,parent,classroom,email) VALUES ('".$sid."', '".$fname."', '".$lname."','".$dob."','".$address."','".$gender."','".$parent."','".$classroom."','".$email."')";

                        if ($conn->query($sql) === TRUE) {
                         echo "<script type='text/javascript'> var x = document.getElementById('truemsg');
                         x.style.display='block';</script>";
                       } else {
                       }
                     } catch (Exception $e) {
                     }
                   }
                   ?>
                 <?php }elseif (isset($_GET['update'])) { ?>
                  <div class="alert alert-success alert-dismissible" style="display: none;" id="truemsg">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-check"></i> ¡Listo!</h4>
                    Los datos se han actualizado correctamente
                  </div>

                  <?php

                  if (isset($_POST['submit'])) {
                    $sid = $_POST['sid'];
                    $fname = $_POST['fname'];
                    $lname = $_POST['lname'];
                    $classroom = $_POST['classroom'];
                    $email = $_POST['email'];
                    $dob = date_format(new DateTime($_POST['dob']),'Y-m-d');
                //echo $dob;
                    $gender = $_POST['gender'];
                    $address = $_POST['address'];
                    $parent = $_POST['parent'];
                    try {

                      $sql = "UPDATE student set fname='".$fname."',lname='".$lname."',bday='".$dob."',address='".$address."',gender='".$gender."',parent=".$parent.",classroom='".$classroom."',email='".$email."' where sid='".$sid."'";


                   // $sql = "INSERT INTO student (sid,fname,lname,bday,address,gender,parent,classroom) VALUES ('".$sid."', '".$fname."', '".$lname."','".$dob."','".$address."','".$gender."','".$parent."','".$classroom."')";

                      if ($conn->query($sql) === TRUE) {
                       echo "<script type='text/javascript'> var x = document.getElementById('truemsg');
                       x.style.display='block';</script>";
                     } else {
                     }

                   } catch (Exception $e) {

                   }
                 }
               }

               ?>
               <form role="form" method="POST" >
                <div class="box-body">

                 <div class="form-group">
                  <label for="exampleInputPassword1">Id del Esudiante</label>
                  <input name="sid" type="text" class="form-control" id="exampleInputPassword1"  required value=<?php echo "'".$sid."'"; ?>>
                </div>

                <div class="form-group">
                  <label for="exampleInputPassword1">Nombre</label>
                  <input name="fname" type="text" class="form-control" id="exampleInputPassword1" required value=<?php echo "'".$fname."'"; ?>>
                </div>

                <div class="form-group">
                  <label for="exampleInputPassword1">Apellido</label>
                  <input name="lname" type="text" class="form-control" id="exampleInputPassword1"  required value=<?php echo "'".$lname."'"; ?>>
                </div>

                <div class="form-group">

                  <label>Fecha de Nacimiento</label>

                  <div class="input-group date">
                    <input type="date" name='dob' class="form-control pull-right" id="datepicker" placeholder="Select Student's Data of Birth" value=<?php echo "'".$dob."'"; ?>>
                  </div>
                </div>

                <div class="form-group">
                  <label for="exampleInputPassword1">Genero</label>
                  <div class="radio ">
                    <label><input type="radio" name="gender" value="Male"  <?php if($gender=='Male'){echo 'checked';} ?>> Masculino</label>
                  </div>
                  <div class="radio ">
                    <label><input type="radio" name="gender" value="Female" <?php if($gender=='Female'){echo 'checked';} ?>> Femenino</label>
                  </div>
                </div>

                <div class="form-group">
                  <label for="exampleInputPassword1">Email</label>
                  <input name="email" type="email" class="form-control" id="exampleInputPassword1"  required value=<?php $email; ?>>
                </div>



                <div class="form-group">
                  <label for="exampleFormControlTextarea1">Dirección</label>
                  <textarea name="address" class="form-control" id="exampleFormControlTextarea1" rows="2"><?php echo $address; ?></textarea>
                </div>
                <div class="form-group">
                  <label>Clase</label>
                  <select class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1" aria-hidden="true" name="classroom"><option >Select Class Room</option>
                    <?php
                    $sql = "SELECT * FROM classroom";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                   // output data of each row
                     while($row = $result->fetch_assoc()) {
                      echo "<option "; if($classroom==$row["hno"]){echo 'selected="selected"';} echo " value='".$row["hno"]."' >".$row["title"]."_ID:".$row["hno"]."</option>";
                    }
                  }
                  ?>
                </select>
              </div>


              <div class="form-group">
                <label>Acudiente</label>
                <select name="parent" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1" aria-hidden="true" >
                 <option value="0">Seleccionar</option>

                 <?php

                 $sql = "SELECT * FROM parent";
                 $result = $conn->query($sql);

                 if ($result->num_rows > 0) {
                   // output data of each row
                   while($row = $result->fetch_assoc()) {


                    echo "<option "; if($parent==$row["pid"]){echo 'selected="selected"';} echo " value='".$row["pid"]."' >".$row["fname"]." ".$row["lname"]." - ID:".$row["pid"]."</option>";
                  }
                }

                ?>
              </select>

            </div>
          </div>
          <!-- /.box-body -->

          <div class="box-footer">
            <button type="submit" name="submit" value="submit" class="btn btn-primary">Actualizar Estudiante</button>
          </div>
        </form>

      </div>
    </div>




  </div>

  <div class="col-md-9">

    <div class="x_panel">
      <div class="x_title">
        <h2><small>Tabla de Estudiantes</small></h2>
        <ul class="nav navbar-right panel_toolbox">
          <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
              <a class="dropdown-item" href="#">Ajustes A</a>
              <a class="dropdown-item" href="#">Ajustes B</a>
            </div>
          </li>
          <li><a class="close-link"><i class="fa fa-close"></i></a>
          </li>
        </ul>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <div class="row">
          <div class="col-sm-12">
            <div class="card-box table-responsive">
              <p class="text-muted font-13 m-b-30">
                Sistema de Gestión Estudiantil
              </p>
              <table id="datatable-buttons" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                   <th>Cedula</th>
                   <th>Nombre</th>
                   <th>Nacimiento</th>
                   <th>Genero</th>
                   <th>Dirección</th>
                   <th>Clase</th>
                   <th>Acudiente</th>
                   <th>Acciones</th>
                 </tr>
               </thead>
               <tbody>
                 <?php

                 $sql = "SELECT * FROM student";
                 $result = $conn->query($sql);

                 if ($result->num_rows > 0) {
                   // output data of each row
                   while($row = $result->fetch_assoc()) {
                    $class = (isset($_GET['update']) && $_GET['update'] == $row["sid"])?'parent':'';
                    echo "<tr class='{$class}'><td> " . $row["sid"]. " </td><td> " . $row["fname"]." ". $row["lname"]. " </td><td> " . $row["bday"]. "</td><td>" . $row["gender"]. "</td><td>" . $row["address"]. "</td><td>" . $row["classroom"]. "</td><td>" . $row["parent"]. "</td><td><a href='student.php?update=". $row["sid"]."'><small class='btn btn-sm btn-primary'>Update</small></a></td></tr>";
                  }
                }

                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
<!-- /.box -->

</div>

</div>
<footer>
  <div class="pull-right">
    Gentelella - Bootstrap Admin Template by <a href="https://colorlib.com">Colorlib</a>
  </div>
  <div class="clearfix"></div>
</footer>
</div>
</div>
<?php include_once 'footer.php'; ?>

</body>

</html>