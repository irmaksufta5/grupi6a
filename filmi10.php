<html>
  <head>
    <link rel="stylesheet" type="text/css" href="thefallout.css"/>
  <a href='filmi10.html'class="tag"></a></div>
  </head>
  <body>
  <div  class="fillimi"> 
  <div class="clearfix"></div>
  <br><br>
  <div class="box3">
<a><img href src="images/f10.jpg"></a></div>

<div class="bg">
<p>"Kelyshi njerezor, Mogli largohet nga xhungla pas nje kercenimi nga tigri Shir Kan. </p>
<p>I shoqeruar nga pantera Bagira dhe ariu Balu, Mogli nis nje udhetim te zbulimit te vetvetes </p>
 <p>edhe pse ai perballet me krijesa qe nuk kane interesa te perbashketa."</p>
<p style=color:#0086d0;>Filmi fillon:02.07.2023 </p>
 <script>
    function reserveTicket() {
      var movie = document.getElementById("movie").value;
      var date = document.getElementById("date").value;
      var seats = document.getElementById("seats").value;
      var name = document.getElementById("name").value;
      var email = document.getElementById("email").value;
      var phone = document.getElementById("phone").value;

      if (movie === "" || date === "" || seats === "" || name === "" || email === "" || phone === "") {
        alert("Ju lutem plotesoni te gjitha fushat e nevojshme!");
      } else {
        alert("Bileta juaj u rezervua me sukses, ju lutem lajmerohuni tek arka per marrjen e biletes!");
      }
    }
  </script>
</head>
<body>
<div class="Rezervimi">
  <h1  style=color:#0086d0;>Rezervoni nje bilete</h1>

  <label for="movie">Film:</label>
  <br>
  <input type="text" id="movie" name="movie" required>
  <br>

  <label for="date">Data:</label>
  <br>
  <input type="date" id="date" name="date" required>
  <br>

  <label for="seats">Numri i vendeve:</label><br>
  <input type="number" id="seats" name="seats" required>
<br>

  <label for="name">Emri:</label><br>
  <input type="text" id="name" name="name" required>
<br>

  <label for="email">Email:</label><br>
  <input type="email" id="email" name="email" required>
<br>

  <label for="phone">Telefoni:</label><br>
  <input type="tel" id="phone" name="phone" required>
<br>

  <button onclick="reserveTicket()">Rezervo tani</button>
  </div>

</body>
</html>
