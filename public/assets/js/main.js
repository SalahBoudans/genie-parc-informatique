const listItems = document.querySelectorAll(".sidebar-list li");

listItems.forEach((item) => {
  item.addEventListener("click", () => {
    let isActive = item.classList.contains("active");

    listItems.forEach((el) => {
      el.classList.remove("active");
    });

    if (isActive) item.classList.remove("active");
    else item.classList.add("active");
  });
});

const toggleSidebar = document.querySelector(".toggle-sidebar");
const logo = document.querySelector(".logo-box");
const sidebar = document.querySelector(".sidebar");

toggleSidebar.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});

logo.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});

/* =============== temporary-alerts =============== */
document.addEventListener('DOMContentLoaded', function () {
  var alerts = document.getElementsByClassName('alert');
  var refAlert = document.getElementById('ref');
  var classAlert = document.getElementById('class');
  var nom = document.getElementById('Nom');
  var id = document.getElementById('input_id');
  
  setTimeout(function () {
    for (var i = 0; i < alerts.length; i++) {
      alerts[i].remove();
    }
    
    if (refAlert) {
      refAlert.remove();
    }
    
    if (classAlert) {
      classAlert.remove();
    }
    
    if (nom) {
      nom.remove();
    }
    
    if (id) {
      id.remove();
    }
  }, 3000); // Remove the alerts after 3 seconds (adjust as needed)
});


/* =============== Etablissement-Modal-Edit =============== */

function EtabEditModal(gresa, nom, commune,milieu,cycle,type,ref_type,nb_eleves,nb_classes) {
    document.getElementById('gressa').value = gresa;
    document.getElementById('nom').value = nom;
    document.getElementById('commune').value = commune;
    document.getElementById('milieu').value = milieu;
    document.getElementById('cycle').value = cycle;
    document.getElementById('type').value = type;
    document.getElementById('ref_type').value = ref_type;
    document.getElementById('nb_eleves').value = nb_eleves;
    document.getElementById('nb_classes').value = nb_classes;
}

/* =============== Etablissement-Modal-Delete =============== */

function DeleteModal(id){
  document.getElementById('idDel').value = id;
}

/* =============== Materiel-Modal-Edit =============== */

function MaterielEditModal(id,gresa,type,etat,date_reception,description){
  document.getElementById('id').value = id;
  document.getElementById('gresa').value = gresa;
  document.getElementById('type').value = type;
  document.getElementById('etat').value = etat;
  document.getElementById('date_reception').value = date_reception;
  document.getElementById('description').value = description;
}

/* =============== Internet-Modal-Edit =============== */
function InternetEditModal(id,gresa,type,etat,operateur){
  document.getElementById('id').value = id;
  document.getElementById('gresa').value = gresa;
  document.getElementById('type').value = type;
  document.getElementById('etat').value = etat;
  document.getElementById('operateur').value = operateur;
}

/* =============== Users-Modal-Edit =============== */
function UserEditModal(id,name,email,role){
  document.getElementById('id').value = id;
  document.getElementById('name').value = name;
  document.getElementById('email').value = email;
  document.getElementById('role').value = role;
}





