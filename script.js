
const nameInput = document.getElementById("nameInput");
const serviceInput = document.getElementById("serviceInput");
const dateInput = document.getElementById("dateInput");
const timeInput = document.getElementById("timeInput");
const today = new Date().toISOString().split("T")[0];
dateInput.min = today;
const bookBtn = document.getElementById("bookBtn");

const appointmentList = document.getElementById("appointmentList");
const totalAppointments = document.getElementById("totalAppointments");
const nextAppointment = document.getElementById("nextAppointment");
const todayCount = document.getElementById("todayCount");

const serviceCards = document.querySelectorAll(".service");

let appointments = [];
localStorage.removeItem("beautyAppointments");

serviceCards.forEach(function(card) {
  card.addEventListener("click", function() {
    serviceCards.forEach(function(item) {
      item.classList.remove("active-service");
    });

    card.classList.add("active-service");
    serviceInput.value = card.dataset.service;
  });
});

serviceInput.addEventListener("change", function() {
  serviceCards.forEach(function(card) {
    card.classList.remove("active-service");

    if (card.dataset.service === serviceInput.value) {
      card.classList.add("active-service");
    }
  });
});

function saveAppointments() {
  localStorage.setItem("beautyAppointments", JSON.stringify(appointments));
}

function renderAppointments() {
  appointmentList.innerHTML = "";

  appointments.sort(function(a, b) {
    return new Date(a.date + " " + a.time) - new Date(b.date + " " + b.time);
  });

  totalAppointments.innerText = appointments.length;

  if (appointments.length > 0) {
    nextAppointment.innerText = appointments[0].date + " u " + appointments[0].time;
  } else {
    nextAppointment.innerText = "-";
  }

  const today = new Date().toISOString().split("T")[0];

  const todayAppointments = appointments.filter(function(item) {
    return item.date === today;
  });

  if (todayAppointments.length === 1) {
    todayCount.innerText = "1 termin";
  } else {
    if (todayCount) {
  todayCount.innerText = todayAppointments.length + " termina";
}
  }

  if (appointments.length === 0) {
    appointmentList.innerHTML = `
      <div class="empty">
        Još nema zakazanih termina.
      </div>
    `;
    return;
  }

  appointments.forEach(function(appointment, index) {
    const item = document.createElement("div");
    item.className = "appointment-item";

    item.innerHTML = `
      <div>
        <strong>${appointment.name}</strong>
        <p>${appointment.service} • ${appointment.date} • ${appointment.time}</p>
      </div>

      <button class="delete-btn" onclick="deleteAppointment(${index})">
        Obriši
      </button>
    `;

    appointmentList.appendChild(item);
  });
}

function deleteAppointment(index) {
  const appointment = appointments[index];

  if (!appointment || !appointment.id) {
    alert("Greška: termin nema ID.");
    return;
  }

  fetch("delete_appointment.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "id=" + encodeURIComponent(appointment.id)
  })
  .then(function(response) {
    return response.text();
  })
  .then(function(data) {

    appointments.splice(index, 1);

    saveAppointments();
    renderAppointments();

    alert(data.trim());
  });
}

bookBtn.addEventListener("click", function() {
  if (
    nameInput.value === "" ||
    serviceInput.value === "" ||
    dateInput.value === "" ||
    timeInput.value === ""
  ) {
    alert("Popuni sva polja!");
    return;
  }
  const now = new Date();

const selectedDateTime = new Date(dateInput.value + "T" + timeInput.value);

if (selectedDateTime < now) {
  alert("Ne možete zakazati termin u prošlosti!");
  return;
}

  const exists = appointments.some(function(item) {
    return item.date === dateInput.value && item.time === timeInput.value;
  });

  if (exists) {
    alert("Ovaj termin je već zauzet!");
    return;
  }

  const appointment = {
    name: nameInput.value,
    service: serviceInput.value,
    date: dateInput.value,
    time: timeInput.value
  };

  
  fetch("save_appointment.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/x-www-form-urlencoded"
  },
  body:
    "client_name=" + encodeURIComponent(appointment.name) +
    "&service=" + encodeURIComponent(appointment.service) +
    "&appointment_date=" + encodeURIComponent(appointment.date) +
    "&appointment_time=" + encodeURIComponent(appointment.time)
})
.then(function(response) {
  return response.text();
})
.then(function(data) {
  alert(data.trim());
  loadAppointmentsFromDatabase();
});

  nameInput.value = "";
  serviceInput.value = "";
  dateInput.value = "";
  timeInput.value = "";


});
function loadAppointmentsFromDatabase() {
  fetch("get_appointments.php")
    .then(function(response) {
      return response.json();
    })
    .then(function(data) {
      appointments = data;
      saveAppointments();
      renderAppointments();
    });
}

loadAppointmentsFromDatabase();