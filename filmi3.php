<html>
  <head>
    <link rel="stylesheet" type="text/css" href="thefallout.css"/>
  </head>
  <body> 
  <a href='filmi3.html'class="p2"></p></a></div>
  <div  class="fillimi">
  <div class="box3">
<a><img href src="image/f3.jpg"></a></div>

<div class="bg">
<p>"Sekretet dhe demonet private shfaqen kur nje çift i ri ne dukje perfekt konkurrojne
 <p>per nje qmim prej 5 milione dollaresh duke u izoluar ne nje dhome te bardhe dhe bosh per 50 dite.</p>
<p> Pa telefona, pa familje, vetem dhoma qe perpiqet te thyeje vendosmerine e tyre..."</p>
<p style=color:#0086d0;>Filmi fillon:03.07.2023 </p> 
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
  <h1 style=color:#0086d0;>Rezervoni nje bilete</h1>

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
  </body>
  </html>
