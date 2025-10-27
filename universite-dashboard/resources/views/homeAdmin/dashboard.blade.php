<?php
// Connexion à la base de données (pour récupérer la liste initiale des étudiants)
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = $pdo->query("SELECT ine, nom, prenom, annee, email, sexe FROM students ORDER BY nom ASC");
    $students = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur base données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <link rel="stylesheet" href="/css/dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    /* Simple styles pour la table et sidebar */
    body { font-family: Arial, sans-serif; margin: 0; display: flex; }
    .sidebar { width: 220px; background: #2c3e50; color: white; padding: 20px; min-height: 100vh; }
    .sidebar h2 { margin-top: 0; }
    .sidebar nav a { color: white; display: block; padding: 10px 0; text-decoration: none; }
    .sidebar nav a:hover { background: #34495e; }
    .main { flex-grow: 1; padding: 20px; }
    table { border-collapse: collapse; width: 100%; margin-top: 15px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    button.edit-btn { padding: 5px 10px; cursor: pointer; }
    label { display: block; margin-top: 10px; }
    input, select { width: 100%; padding: 6px; margin-top: 4px; }
    button[type=submit] { margin-top: 12px; padding: 10px 15px; cursor: pointer; }
  </style>
</head>
<body>
  
<div class="sidebar" id="sidebar">
  <div class="admin-info">
    <h2>Administrateur</h2>  
    <img src="/image/profile-avatar-account-icon-16699.png" alt="Avatar Admin" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 3px solid #4caf50;"/>
    <div style="border-bottom: 2px solid #4caf50; border-radius: 6px;">
      <p><strong></strong> {{ $admin->nom }}</p>
      <p><strong></strong> {{ $admin->email }}</p>
    </div>
  </div>
  <nav>
    <a href="#" data-section="students"><i class="fas fa-users"></i> Étudiants</a>
    <a href="#" data-section="add"><i class="fas fa-user-plus"></i> Inscrire</a>
    <a href="#" data-section="notes"><i class="fas fa-pen"></i> Ajouter Note</a>
    <a href="#" data-section="print"><i class="fas fa-print"></i> Imprimer Notes</a>
    <a href="#" data-section="stats"><i class="fas fa-chart-pie"></i> Statistiques</a>
    <a href="/logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </nav>
</div>

<div class="main" id="main-content">
  <header>
    Dashboard Université
  </header>

  <!-- Section Étudiants -->
  <section id="students" class="active">
    <h3>Liste des Étudiants</h3>
    <label for="filter-level">Filtrer par niveau :</label>
    <select id="filter-level" style="border: 2px solid #4caf50">
      <option value="">-- Tous --</option>
      <option value="L1">L1</option>
      <option value="L2">L2</option>
      <option value="L3">L3</option>
      <option value="M1">M1</option>
      <option value="M2">M2</option>
    </select>

    <table id="students-table">
      <thead>
        <tr>
          <th>INE</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Niveau</th>
          <th>Email</th>
          <th>Genre</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <!-- Contenu ajouté en JS -->
      </tbody>
    </table>
  </section>

  <!-- Section Ajouter Étudiant -->
  <section id="add">
    <h3 id="form-title">Inscrire un Étudiant</h3>
    <form id="add-student-form">
      <label for="student-ine">INE</label>
      <input type="text" id="student-ine" maxlength="20" required />

      <label for="student-nom">Nom</label>
      <input type="text" id="student-nom" required />

      <label for="student-prenom">Prénom</label>
      <input type="text" id="student-prenom" required />

      <label for="student-level">Niveau</label>
      <select id="student-level" required>
        <option value="">-- Choisir --</option>
        <option value="L1">L1</option>
        <option value="L2">L2</option>
        <option value="L3">L3</option>
        <option value="M1">M1</option>
        <option value="M2">M2</option>
      </select>

      <label for="student-email">Email</label>
      <input type="email" id="student-email" required />

      <label for="student-sexe">Genre</label>
      <select id="student-sexe" required>
        <option value="">-- Choisir --</option>
        <option value="Homme">Homme</option>
        <option value="Femme">Femme</option>
        <option value="Autre">Autre</option>
      </select>

      <button type="submit" id="submit-button">Ajouter</button>
      <button type="button" id="cancel-edit" style="display:none; margin-left:10px;">Annuler</button>
    </form>
  </section>

  <!-- Section Ajouter Note -->
  <section id="notes">
  <h3>Ajouter une Note</h3>
  <form id="add-note-form">
      <label for="note-student">Étudiant (INE)</label>
      <select id="note-student" required>
        <option value="">-- Choisir étudiant --</option>
      </select>

      <label for="note-matiere">Matière</label>
      <select id="note-matiere" maxlength="100" required>
        <option value="">-- Choisir étudiant --</option>
        <option value="Algorithme">Algorithme</option>
        <option value="Maths">Maths</option>
        <option value="Réseau">Réseau</option>
        <option value="Programmation">Programmation</option>
      </select>

      <label for="note-value">Note (0-20)</label>
      <input type="number" id="note-value" min="0" max="20" step="0.1" required />

      <button type="submit">Ajouter la note</button>
  </form>

  <h4>Liste des Notes</h4>

  <input type="text" id="searchInput"  style="border: 2px solid #4caf50" placeholder="Rechercher INE, Nom, Prénom, Matière..." style="margin-bottom:10px; padding:5px; width: 350px;" />

  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>INE</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Matière</th>
            <th>Note</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="notesTableBody">
      @foreach($notes as $note)
      <tr>
          <td>{{ $note->ine }}</td>
          <td>{{ $note->nom }}</td>
          <td>{{ $note->prenom }}</td>
          <td>{{ $note->matiere }}</td>
          <td>{{ $note->note }}</td>
          <td>
            <div id="btn-action">
              <button class="edit-note-btn" data-ine="{{ $note->ine }}" data-matiere="{{ $note->matiere }}" data-note="{{ $note->note }}">Modifier</button>
              <button class="delete-note-btn" style="color: white; background-color: red;" data-ine="{{ $note->ine }}" data-matiere="{{ $note->matiere }}">Supprimer</button>
            </div>
          </td>
      </tr>
      @endforeach
    </tbody>

  </table>

  <script>
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('notesTableBody');

    searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();
      const rows = tableBody.getElementsByTagName('tr');

      for (let row of rows) {
        const ine = row.cells[0].textContent.toLowerCase();
        const nom = row.cells[1].textContent.toLowerCase();
        const prenom = row.cells[2].textContent.toLowerCase();
        const matiere = row.cells[3].textContent.toLowerCase();

        if (ine.includes(filter) || nom.includes(filter) || prenom.includes(filter) || matiere.includes(filter)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      }
    });



    // --- POUR MODIFIER UNE NOTE ---
      let editingNote = false;
      let editingIne = null;
      let editingMatiere = null;

      document.addEventListener('click', e => {
        if (e.target.classList.contains('edit-note-btn')) {
          editingNote = true;
          editingIne = e.target.dataset.ine;
          editingMatiere = e.target.dataset.matiere;

          document.getElementById('note-student').value = editingIne;
          document.getElementById('note-matiere').value = editingMatiere;
          document.getElementById('note-value').value = e.target.dataset.note;
          addNoteForm.querySelector('button[type="submit"]').textContent = 'Mettre à jour';
          loadNotes();
        }

    // --- POUR SUPPRIMER UNE NOTE ---
        if (e.target.classList.contains('delete-note-btn')) {
          const ine = e.target.dataset.ine;
          const matiere = e.target.dataset.matiere;
          if (!confirm(`Supprimer la note de ${matiere} pour l'étudiant ${ine} ?`)) return;

          fetch('api/delete_note.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ine, matiere })
          })
          .then(res => res.json())
          .then(result => {
            if (result.success) {
              alert('Note supprimée.');
              loadNotes(); // recharge les notes
            } else {
              alert('Erreur : ' + result.error);
            }
          })
          .catch(err => alert('Erreur réseau : ' + err.message));
        }
      });






  </script>


  </section>

  <section id="print">
  <h2>Imprimer les notes d’un étudiant</h2>
  <form id="printForm">
    <label for="printCne">INE de l'étudiant :</label>
    <input type="text" id="printCne" required />
    <button type="submit">Afficher les notes</button>
  </form>
  <div id="printResult" style="margin-top: 20px;"></div>

  <script>
    const printForm = document.getElementById('printForm'); // formulaire d'impression
    const printIneInput = document.getElementById('printCne'); // input pour le CNE/INE
    const printResult = document.getElementById('printResult');

    printForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const cne = printIneInput.value.trim();
      if (!cne) {
        alert("Veuillez entrer un CNE/INE.");
        return;
      }

      try {
        // Appel API Laravel : route à créer côté backend (voir ci-dessous)
        const res = await fetch(`http://127.0.0.1:8000/students/${cne}/full`);
        if (!res.ok) {
          alert(`Aucun étudiant trouvé avec le CNE : ${cne}`);
          return;
        }
        const studentWithNotes = await res.json();

        // Construction du contenu à afficher / imprimer
        let content = `
          <h2>Fiche de l'étudiant</h2>
          <p><strong>INE:</strong> ${studentWithNotes.ine}</p>
          <p><strong>Nom:</strong> ${studentWithNotes.nom}</p>
          <p><strong>Prénom:</strong> ${studentWithNotes.prenom}</p>
          <p><strong>Niveau:</strong> ${studentWithNotes.annee}</p>
          <p><strong>Email:</strong> ${studentWithNotes.email}</p>
          <p><strong>Sexe:</strong> ${studentWithNotes.sexe}</p>
          <h3>Notes</h3>
        `;

        if (!studentWithNotes.notes || studentWithNotes.notes.length === 0) {
          content += '<p>Aucune note trouvée.</p>';
        } else {
          content += '<ul>';
          studentWithNotes.notes.forEach(note => {
            content += `<li>${note.matiere} : ${note.note}</li>`;
          });
          content += '</ul>';
        }

        // Affichage dans la div
        printResult.innerHTML = content;

        // Ouvre la fenêtre d'impression
        const printWindow = window.open('', '', 'width=600,height=600');
        printWindow.document.write(`<html><head><title>Fiche Étudiant</title></head><body>${content}</body></html>`);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();

      } catch (error) {
        alert("Erreur réseau : " + error.message);
      }
    });
  </script>
</section>


  <!-- Section Statistiques -->
  <section id="stats" style= "margin-left : 50px;">
    <h3>Statistiques</h3>
    <div style="display: flex; align-items: center; gap: 30px;">
      <div style="width: 550px;">
        <canvas id="stats-chart" width="400" height="200"></canvas>
      </div>
      <div style="display: flex; gap: 20px; margin-top: 30px;">
          <!-- Card Homme -->
          <div style="flex: 1; padding: 10px; background-color: #e3f2fd; border-radius: 10px; text-align: center;">
            <h3><i class="fas fa-mars" style="color:#2196f3;"></i> Hommes</h3>
            <p id="homme-count" style="font-size: 2rem; font-weight: bold;">...</p>
          </div>

          <!-- Card Femme -->
          <div style="flex: 1; padding: 10px; background-color: #fce4ec; border-radius: 10px; text-align: center;">
            <h3><i class="fas fa-venus" style="color:#e91e63;"></i> Femmes</h3>
            <p id="femme-count" style="font-size: 2rem; font-weight: bold;">...</p>
          </div>
      </div>

    </div>

    
    <h4>Répartition Hommes/Femmes par niveau</h4>
    <div id="gender-charts-container" style="display:flex; gap:20px; flex-wrap:wrap;">
      <!-- Graphes en anneau seront injectés ici -->
    </div>
  </section>
</div>

<script>
  // Données initiales depuis PHP
  let students = <?= json_encode($students) ?>;

  const studentsTableBody = document.querySelector('#students-table tbody');
  const filterLevel = document.getElementById('filter-level');
  const navLinks = document.querySelectorAll('.sidebar nav a[data-section]');
  const addStudentForm = document.getElementById('add-student-form');
  const noteStudentSelect = document.getElementById('note-student');
  const addNoteForm = document.getElementById('add-note-form');
  const formTitle = document.getElementById('form-title');
  const submitButton = document.getElementById('submit-button');
  const cancelEditButton = document.getElementById('cancel-edit');

  let isEditing = false;
  let currentIne = null;


 function loadNotes() {
    fetch('api/get_notes.php')
      .then(res => res.json())
      .then(data => {
        const tbody = document.getElementById('notesTableBody');
        tbody.innerHTML = '';

        data.forEach(note => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${note.student_ine}</td>
            <td>${note.nom}</td>
            <td>${note.prenom}</td>
            <td>${note.matiere}</td>
            <td>${note.note}</td>
            <td>
              <div id="btn-action">
                <button class="edit-note-btn" data-ine="${note.student_ine}" data-matiere="${note.matiere}" data-note="${note.note}">Modifier</button>
                <button class="delete-note-btn" data-ine="${note.student_ine}" style="color: white; background-color: red;" data-matiere="${note.matiere}" style="color: red;">Supprimer</button>
              </div>
            </td>
          `;
          tbody.appendChild(tr);
        });
      })
      .catch(err => {
        alert("Erreur lors du chargement des notes : " + err.message);
      });
  }





  // Affiche les étudiants dans le tableau, filtre par niveau si demandé
  function displayStudents(filter = '') {
    studentsTableBody.innerHTML = '';

    let filtered = students;
    if (filter) {
      filtered = students.filter(s => s.annee === filter);
    }

    filtered.forEach(s => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${s.ine}</td>
        <td>${s.nom}</td>
        <td>${s.prenom}</td>
        <td>${s.annee}</td>
        <td>${s.email}</td>
        <td>${s.sexe}</td>
        <td>
          <div id="btn-action">
            <button class="edit-btn" data-ine="${s.ine}">Modifier</button>
            <button style="background-color: red;" class="delete-btn" data-ine="${s.ine}">Supprimer</button>
          </div>
          
        </td>
         
      `;
      studentsTableBody.appendChild(tr);
    });

    // Remplit la liste des étudiants pour l’ajout de notes
    noteStudentSelect.innerHTML = '<option value="">-- Choisir étudiant --</option>';
    filtered.forEach(s => {
      const option = document.createElement('option');
      option.value = s.ine;
      option.textContent = `${s.nom} ${s.prenom} (${s.ine})`;
      noteStudentSelect.appendChild(option);
    });

    addEditListeners();
    addDeleteListeners();
  }

  function addDeleteListeners() {
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.onclick = async () => {
            if (!confirm('Confirmer la suppression de cet étudiant ?')) return;

            const ine = btn.getAttribute('data-ine');
            try {
                const response = await fetch('api/delete_student.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ine })
                });
                const result = await response.json();

                if (result.success) {
                // Retirer l'étudiant du tableau local JS
                students = students.filter(s => s.ine !== ine);
                displayStudents(filterLevel.value);
                alert('Étudiant supprimé.');
                } else {
                alert('Erreur : ' + result.error);
                }
            } catch (error) {
                alert('Erreur réseau : ' + error.message);
            }
            };
        });
    }

  const notesTableBody = document.querySelector('#notes-table tbody');


  // Ajoute les gestionnaires d'événement pour les boutons Modifier
  function addEditListeners() {
    document.querySelectorAll('.edit-btn').forEach(btn => {
      btn.onclick = () => {
        const ine = btn.getAttribute('data-ine');
        const student = students.find(s => s.ine === ine);
        if (!student) return;

        // Remplit le formulaire avec les données de l'étudiant
        document.getElementById('student-ine').value = student.ine;
        document.getElementById('student-ine').disabled = true;
        document.getElementById('student-nom').value = student.nom;
        document.getElementById('student-prenom').value = student.prenom;
        document.getElementById('student-level').value = student.annee;
        document.getElementById('student-email').value = student.email;
        document.getElementById('student-sexe').value = student.sexe;

        isEditing = true;
        currentIne = student.ine;

        // Change la section affichée vers le formulaire
        navLinks.forEach(link => {
          if (link.getAttribute('data-section') === 'add') link.click();
        });

        // Change le texte du formulaire et affiche bouton annuler
        formTitle.textContent = 'Modifier un Étudiant';
        submitButton.textContent = 'Mettre à jour';
        cancelEditButton.style.display = 'inline-block';
      };
    });
  }

  // Annule la modification en cours et réinitialise le formulaire
  cancelEditButton.onclick = () => {
    isEditing = false;
    currentIne = null;
    addStudentForm.reset();
    document.getElementById('student-ine').disabled = false;
    formTitle.textContent = 'Ajouter un Étudiant';
    submitButton.textContent = 'Ajouter';
    cancelEditButton.style.display = 'none';

    // Retourne à la liste des étudiants
    navLinks.forEach(link => {
      if (link.getAttribute('data-section') === 'students') link.click();
    });
  };

  // Filtrer la liste des étudiants quand on change le niveau
  filterLevel.addEventListener('change', () => {
    displayStudents(filterLevel.value);
  });

  // Changement de section via le menu sidebar
  navLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const sectionId = link.getAttribute('data-section');
      document.querySelectorAll('section').forEach(sec => {
        sec.classList.toggle('active', sec.id === sectionId);
      });
    });
  });

  // Gestion du formulaire d'ajout / modification d'un étudiant
  addStudentForm.addEventListener('submit', async e => {
        e.preventDefault();

        const newStudent = {
            ine: document.getElementById('student-ine').value.trim(),
            nom: document.getElementById('student-nom').value.trim(),
            prenom: document.getElementById('student-prenom').value.trim(),
            annee: document.getElementById('student-level').value,
            email: document.getElementById('student-email').value.trim(),
            sexe: document.getElementById('student-sexe').value
        };

        if (!newStudent.ine || !newStudent.nom || !newStudent.prenom || !newStudent.annee || !newStudent.email) {
            alert("Tous les champs sont obligatoires.");
            return;
        }

        const url = isEditing ? 'api/update_student.php' : 'api/add_student.php';

        try {
            const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(newStudent)
            });

            const result = await response.json();
            if (result.success) {
            const index = students.findIndex(s => s.ine === newStudent.ine);
            if (index !== -1) students[index] = newStudent;
            else students.push(newStudent);

            displayStudents(filterLevel.value);
            addStudentForm.reset();
            isEditing = false;
            document.getElementById('student-ine').disabled = false;

            navLinks.forEach(link => {
                if (link.getAttribute('data-section') === 'students') link.click();
            });
            } else {
            alert("Erreur : " + result.error);
            }
        } catch (err) {
            alert("Erreur réseau : " + err.message);
        }
    });

  // Ajouter une note
  addNoteForm.addEventListener('submit', async e => {
    e.preventDefault();

    const noteData = {
      ine: noteStudentSelect.value,
      matiere: document.getElementById('note-matiere').value,
      note: parseFloat(document.getElementById('note-value').value)
    };

    if (!noteData.ine || !noteData.matiere || isNaN(noteData.note)) {
      alert("Tous les champs sont obligatoires.");
      return;
    }

    const url = editingNote ? 'api/update_note.php' : 'api/add_note.php';

    try {
      const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(noteData)
      });

      const result = await response.json();
      if (result.success) {
        alert(editingNote ? 'Note mise à jour.' : 'Note ajoutée.');
        editingNote = false;
        editingIne = null;
        editingMatiere = null;
        addNoteForm.reset();
        loadNotes();
        addNoteForm.querySelector('button[type="submit"]').textContent = 'Ajouter la note';
      } else {
        alert("Erreur : " + result.error);
      }
    } catch (err) {
      alert("Erreur réseau : " + err.message);
    }
  });






  // Affiche la liste initiale
  displayStudents();

  // --- Sidebar responsive ---
  const sidebar = document.getElementById('sidebar');

  // Statistiques avec Chart.js (exemple simple)
  function displayStats() {
    const ctx = document.getElementById('stats-chart').getContext('2d');

    // Nombre d'étudiants par niveau
    const levels = ['L1', 'L2', 'L3', 'M1', 'M2'];
    const counts = levels.map(lvl => students.filter(s => s.annee === lvl).length);

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: levels,
        datasets: [{
          label: 'Nombre d\'étudiants',
          data: counts,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: { scales: { y: { beginAtZero: true, precision: 0 } } }
    });
  }



function displayGenderDoughnuts() {
  const container = document.getElementById('gender-charts-container');
  container.innerHTML = ''; // reset

  const levels = ['L1', 'L2', 'L3', 'M1', 'M2'];
  const colors = {
    Homme: '#3498db', // bleu
    Femme: '#e74c3c', // rouge
    Autre: '#95a5a6'  // gris clair pour "Autre"
  };

  levels.forEach(level => {
    // Calcul des effectifs hommes/femmes pour ce niveau
    const countBySex = { Homme: 0, Femme: 0, Autre: 0 };
    students.forEach(s => {
      if (s.annee === level) {
        if (countBySex[s.sexe] !== undefined) {
          countBySex[s.sexe]++;
        } else {
          countBySex.Autre++;
        }
      }
    });

    // Création du canvas
    const canvas = document.createElement('canvas');
    canvas.width = 250;
    canvas.height = 250;

    // Création du conteneur du graphe
    const wrapper = document.createElement('div');
    wrapper.style.textAlign = 'center';
    wrapper.style.width = '250px';

    // Titre
    const title = document.createElement('h5');
    title.textContent = `Niveau ${level}`;
    wrapper.appendChild(title);
    wrapper.appendChild(canvas);
    container.appendChild(wrapper);

    // Données et couleurs
    const dataValues = [countBySex.Homme, countBySex.Femme, countBySex.Autre];
    const dataLabels = ['Homme', 'Femme', 'Autre'];
    const bgColors = ['#3498db', '#e74c3c', '#95a5a6'];

    new Chart(canvas.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: dataLabels,
        datasets: [{
          data: dataValues,
          backgroundColor: bgColors,
          borderWidth: 1,
        }]
      },
      options: {
        responsive: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  });
}



  // Affiche le graphique lorsque la section stats est affichée
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (link.getAttribute('data-section') === 'stats') {
        displayStats();
        displayGenderDoughnuts();
        
      }
    });
  });
  document.addEventListener("DOMContentLoaded", function () {
    fetch('/stats/gender-counts')
        .then(response => response.json())
        .then(data => {
            // Mise à jour des deux cards
            document.getElementById('homme-count').textContent = data.hommes;
            document.getElementById('femme-count').textContent = data.femmes;
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données :', error);
        });
});

</script>

</body>
</html>
