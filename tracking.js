function trackRepair(){

let id=
document.getElementById("bookingId").value;

document.getElementById("result").innerHTML=`

<h2>Booking ID : ${id}</h2>

<ul>

<li>✔ Received</li>

<li>✔ Diagnosing</li>

<li>✔ Repairing</li>

<li>⏳ Quality Check</li>

<li>Pending Completion</li>

</ul>

`;

}
