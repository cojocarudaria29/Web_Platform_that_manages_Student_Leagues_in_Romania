// Global variables
let hideMenuTimer;
let currentUser = null;

// Faculty names mapping for header title
const facultyNames = {
  'etti': 'Electronica, Telecomunicatii si Tehnologia Informatiei',
  'acs': 'Automatica si Calculatoare',
  'economie': 'stiinte Economice',
  'umfcd': 'Medicina Carol Davila',
  'hrmp': 'Resurse Umane si Psihologie',
  'psihologie': 'Psihologie si stiintele Educatiei',
  'litere': 'Litere si Arte',
  'chimie': 'Chimie',
  'dashboard': 'Asociatii Studentesti',
  'events': 'Evenimente',
  'members': 'Membri',
  'join': 'Alatura-te',
  'about': 'Despre noi',
  'login': 'Autentificare / Inregistrare'
};

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Check if user is already logged in
  const savedUser = localStorage.getItem('currentUser');
  if (savedUser) {
    currentUser = JSON.parse(savedUser);
    showApp();
  } else {
    // Show authentication container
    document.getElementById('auth-container').style.display = 'flex';
  }

  // Initialize forms and event listeners
  initForms();
});

function initForms() {
  // Member form
  document.getElementById("memberForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();

    if (name && email) {
      const li = document.createElement("li");
      li.textContent = `${name} - ${email}`;
      document.getElementById("memberList").appendChild(li);
      document.getElementById("name").value = "";
      document.getElementById("email").value = "";
    }
  });

  // Join form
  document.getElementById("joinForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const name = document.getElementById("joinName").value.trim();
    const email = document.getElementById("joinEmail").value.trim();
    const phone = document.getElementById("joinPhone").value.trim();

    if (name && email) {
      alert(`Cererea ta a fost inregistrata!\nNume: ${name}\nEmail: ${email}\nTelefon: ${phone || 'nespecificat'}`);
      document.getElementById("joinName").value = "";
      document.getElementById("joinEmail").value = "";
      document.getElementById("joinPhone").value = "";
    }
  });

  // Login form
  document.getElementById("loginForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();
    const loginMessage = document.getElementById("loginMessage");
    
    if (!username || !password) {
      loginMessage.textContent = 'Te rugam sa completezi toate campurile!';
      loginMessage.style.color = '#d9534f';
      return;
    }

    const userData = localStorage.getItem('user_' + username);
    if (!userData) {
      loginMessage.textContent = 'Utilizatorul nu exista!';
      loginMessage.style.color = '#d9534f';
      return;
    }

    const user = JSON.parse(userData);
    if (user.password !== password) {
      loginMessage.textContent = 'Parola incorecta!';
      loginMessage.style.color = '#d9534f';
      return;
    }

    // Successful login
    currentUser = {
      username: username,
      email: user.email
    };
    localStorage.setItem('currentUser', JSON.stringify(currentUser));
    
    loginMessage.textContent = 'Autentificare reusita!';
    loginMessage.style.color = '#4CAF50';

    setTimeout(showApp, 1000);
  });

  // Registration form
  document.getElementById("registerForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const username = document.getElementById("reg-username").value.trim();
    const email = document.getElementById("reg-email").value.trim();
    const password = document.getElementById("reg-password").value.trim();
    const confirmPassword = document.getElementById("reg-confirm-password").value.trim();
    const registerMessage = document.getElementById("registerMessage");
    
    if (!username || !email || !password || !confirmPassword) {
      registerMessage.textContent = 'Te rugam sa completezi toate campurile!';
      registerMessage.style.color = '#d9534f';
      return;
    }

    if (password !== confirmPassword) {
      registerMessage.textContent = 'Parolele nu coincid!';
      registerMessage.style.color = '#d9534f';
      return;
    }

    if (password.length < 6) {
      registerMessage.textContent = 'Parola trebuie sa aiba minim 6 caractere!';
      registerMessage.style.color = '#d9534f';
      return;
    }

    if (localStorage.getItem('user_' + username)) {
      registerMessage.textContent = 'Utilizatorul exista deja!';
      registerMessage.style.color = '#d9534f';
      return;
    }

    const newUser = {
      username: username,
      email: email,
      password: password
    };
    localStorage.setItem('user_' + username, JSON.stringify(newUser));

    registerMessage.textContent = 'Cont creat cu succes!';
    registerMessage.style.color = '#4CAF50';

    setTimeout(() => {
      showAuthTab('login');
      document.getElementById("username").value = username;
      document.getElementById("password").value = password;
      document.getElementById("loginMessage").textContent = "Te poti autentifica acum!";
      document.getElementById("loginMessage").style.color = "#4CAF50";
    }, 1500);
  });

  // Logout button - FIXED
  document.getElementById("logout-btn")?.addEventListener("click", function(e) {
    e.preventDefault();
    localStorage.removeItem('currentUser');
    currentUser = null;
    location.reload();
  });

  // Hide menus when clicking anywhere
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.marker-menu') && !e.target.closest('.location-marker')) {
      hideAllMarkerMenus();
    }
  });
}

// Show the main app after authentication
function showApp() {
  document.getElementById('auth-container').style.display = 'none';
  document.getElementById('app-container').classList.remove('hidden');
  showSection('dashboard');
}

// Show section in main app
function showSection(id) {
  document.querySelectorAll('main section').forEach(section => {
    section.classList.remove('active');
  });
  document.getElementById(id)?.classList.add('active');
  updateHeaderTitle(id);
  hideAllMarkerMenus();
}

// Update header title
function updateHeaderTitle(sectionId) {
  const headerTitle = document.querySelector('.header-title');
  if (headerTitle) {
    headerTitle.textContent = facultyNames[sectionId] || 'Asociatii Studentesti';
  }
}

function showAuthTab(tabName) {
  // Update tabs only in visible auth section
  document.querySelectorAll('.auth-tabs').forEach(tabGroup => {
    if (tabGroup.offsetParent !== null) { // detecteaza daca este vizibil
      tabGroup.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent.toLowerCase().includes(tabName)) {
          btn.classList.add('active');
        }
      });
    }
  });

  // Update content
  document.querySelectorAll('.auth-tab-content').forEach(content => {
    content.classList.remove('active');
  });
  document.getElementById(`${tabName}-tab`)?.classList.add('active');

  // Clear messages
  const loginMessage = document.getElementById('loginMessage');
  const registerMessage = document.getElementById('registerMessage');
  if (loginMessage) loginMessage.textContent = '';
  if (registerMessage) registerMessage.textContent = '';
}

// Map marker functions
function showMarkerMenu(menuId) {
  hideAllMarkerMenus();
  const menu = document.getElementById(menuId);
  if (menu) {
    menu.style.display = 'flex';
    menu.style.animation = 'fadeIn 0.2s ease-out';
  }
}

function hideAllMarkerMenus() {
  document.querySelectorAll('.marker-menu').forEach(menu => {
    menu.style.display = 'none';
  });
}

function startHideMenuTimer() {
  hideMenuTimer = setTimeout(() => {
    hideAllMarkerMenus();
  }, 300);
}

function clearHideMenuTimer() {
  clearTimeout(hideMenuTimer);
}

// Functii pentru cautare si filtrare
function searchAssociations() {
    const searchBtn = document.getElementById('search-btn');
    const resultsContainer = document.getElementById('search-results');
    
    // Dezactivează butonul pentru a preveni dublu-click
    searchBtn.disabled = true;
    resultsContainer.innerHTML = '<div class="loading">Căutare...</div>';

    const searchData = {
        searchTerm: document.getElementById('search-input').value.trim(),
        city: document.getElementById('city-filter').value,
        year: document.getElementById('year-filter').value,
        faculty: document.getElementById('faculty-filter').value
    };

    fetch('api/search_associations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(searchData)
    })
    .then(async response => {
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Eroare server');
        }
        
        return data;
    })
    .then(data => {
        if (!data.success) {
            throw new Error(data.error || 'Căutarea nu a reușit');
        }
        
        if (data.count === 0) {
            resultsContainer.innerHTML = `
                <div class="no-results">
                    <p>Nu s-au găsit rezultate</p>
                    <button onclick="showAllAssociations()">Afișează toate asociațiile</button>
                </div>
            `;
        } else {
            displaySearchResults(data.data);
        }
    })
    .catch(error => {
        console.error('Eroare căutare:', error);
        resultsContainer.innerHTML = `
            <div class="error">
                <p>Eroare la căutare</p>
                <p><small>${error.message}</small></p>
            </div>
        `;
    })
    .finally(() => {
        searchBtn.disabled = false;
    });
}

function displaySearchResults(results) {
    const container = document.getElementById('search-results');
    container.innerHTML = '';

    const table = document.createElement('table');
    table.className = 'results-table';
    
    // Antet tabel
    table.innerHTML = `
        <thead>
            <tr>
                <th>Asociație</th>
                <th>Acronim</th>
                <th>Facultate</th>
                <th>Oraș</th>
                <th>An înființare</th>
            </tr>
        </thead>
        <tbody>
            ${results.map(item => `
                <tr>
                    <td>${escapeHtml(item.nume)}</td>
                    <td>${escapeHtml(item.acronim)}</td>
                    <td>${escapeHtml(item.numeFacultate)}</td>
                    <td>${escapeHtml(item.oras)}</td>
                    <td>${item.anInfiintare || '-'}</td>
                </tr>
            `).join('')}
        </tbody>
    `;
    
    container.appendChild(table);
}

// Funcție helper pentru prevenirea XSS
function escapeHtml(str) {
    return str ? str.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;') : '';
}

function showAssociationDetails(associationId) {
    fetch(`api/get_association_details.php?id=${associationId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Răspuns API invalid');
            }
            return response.json();
        })
        .then(data => {
            if (!data.success) {
                throw new Error(data.error || 'Eroare necunoscută');
            }
            displayAssociationDetails(data.data);
        })
        .catch(error => {
            console.error('Eroare:', error);
            alert('Eroare la încărcarea detaliilor: ' + error.message);
        });
}

function displayAssociationDetails(association) {
    console.log('Association details:', association); // Adaugă această linie
    // Creăm un modal pentru detalii
    const modal = document.createElement('div');
    modal.className = 'modal-overlay';
    
    // Verificăm și completăm toate câmpurile
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>${association.nume || 'Nume indisponibil'}</h2>
            <p><strong>Acronim:</strong> ${association.acronim || '-'}</p>
            <p><strong>Facultate:</strong> ${association.numeFacultate || '-'}</p>
            <p><strong>Oraș:</strong> ${association.oras || '-'}</p>
            <p><strong>An înfiintare:</strong> ${association.anInfiintare || '-'}</p>
            ${association.website ? `<p><strong>Website:</strong> <a href="${formatUrl(association.website)}" target="_blank">${association.website}</a></p>` : ''}
            ${association.email ? `<p><strong>Email:</strong> <a href="mailto:${association.email}">${association.email}</a></p>` : ''}
            ${association.descriere ? `<div class="description"><h3>Descriere:</h3><p>${association.descriere}</p></div>` : ''}
            
            ${association.membri && association.membri.length > 0 ? `
                <div class="members-section">
                    <h3>Membri (${association.membri.length})</h3>
                    <ul class="members-list">
                        ${association.membri.map(member => `
                            <li>${member.nume} ${member.prenume} - ${member.rol || 'Membru'}</li>
                        `).join('')}
                    </ul>
                </div>
            ` : ''}
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Adăugăm funcționalitate pentru închidere
    modal.querySelector('.close-btn').addEventListener('click', () => {
        document.body.removeChild(modal);
    });
    
    // Închidem la click în afara conținutului
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            document.body.removeChild(modal);
        }
    });
}

// Funcție helper pentru URL-uri
function formatUrl(url) {
    if (!url.match(/^https?:\/\//)) {
        return 'http://' + url;
    }
    return url;
}

// Functie pentru afisarea evenimentelor
function displayEvents(events) {
    console.log('Events data:', events); // Adaugă această linie
    const eventsContainer = document.getElementById('events-container');
    eventsContainer.innerHTML = '';

    if (!events || events.length === 0) {
        eventsContainer.innerHTML = '<p>Nu exista evenimente programate.</p>';
        return;
    }

    events.forEach(event => {
        const eventCard = document.createElement('div');
        eventCard.className = 'event-card';
        
        // Format date properly
        const eventDate = event.dataEveniment ? 
            new Date(event.dataEveniment).toLocaleDateString('ro-RO') : 
            'Nespecificat';
        
        eventCard.innerHTML = `
            <h3>${event.nume || 'Eveniment fara titlu'}</h3>
            <p><strong>Data:</strong> ${eventDate}</p>
            <p><strong>Locatie:</strong> ${event.locatie || 'Nespecificat'}</p>
            <p><strong>Tip:</strong> ${event.tipEveniment || 'Nespecificat'}</p>
            ${event.descriere ? `<p>${event.descriere}</p>` : ''}
            ${event.sponsorPrincipal ? `<p><strong>Sponsor:</strong> ${event.sponsorPrincipal}</p>` : ''}
        `;
        eventsContainer.appendChild(eventCard);
    });
}

function getDomainName(url) {
    try {
        const domain = new URL(ensureHttp(url)).hostname;
        return domain.replace('www.', '');
    } catch {
        return url;
    }
}

function truncateText(text, maxLength) {
    return text.length > maxLength ? `${text.substring(0, maxLength)}...` : text;
}

// For the "Toate" section (if you have one)
function displayAllItems(items) {
    const container = document.getElementById('toate-container');
    container.innerHTML = '<h2>Toate</h2><div class="items-grid"></div>';
    
    const grid = container.querySelector('.items-grid');
    
    if (!items || items.length === 0) {
        grid.innerHTML = '<p>Nu exista elemente de afisat.</p>';
        return;
    }

    items.forEach(item => {
        const card = document.createElement('div');
        card.className = 'item-card';
        
        // Customize based on your item structure
        card.innerHTML = `
            <h3>${item.nume || 'Element'}</h3>
            <p>${item.descriere || ''}</p>
            ${item.data ? `<p><small>${new Date(item.data).toLocaleDateString('ro-RO')}</small></p>` : ''}
        `;
        
        grid.appendChild(card);
    });
}

// Initializare filtre
function initFilters() {
    fetch('api/get_filter_options.php')
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            // Verificăm structura datelor primite
            console.log('Date filtre primite:', data);
            
            // Populare dropdown orașe - cu verificare
            if (data.cities && Array.isArray(data.cities)) {
                populateDropdown('city-filter', data.cities);
            } else {
                console.error('Date orașe invalide:', data.cities);
            }
            
            // Populare dropdown facultăți - cu verificare
            if (data.faculties && Array.isArray(data.faculties)) {
                populateDropdown('faculty-filter', data.faculties);
            } else {
                console.error('Date facultăți invalide:', data.faculties);
            }
            
            // Adăugăm evenimente pentru filtrare
            document.getElementById('search-btn').addEventListener('click', searchAssociations);
            document.getElementById('events-filter-btn').addEventListener('click', filterEvents);
        })
        .catch(error => {
            console.error('Eroare la încărcarea filtrelor:', error);
            // Putem adăuga un mesaj de eroare în UI
            document.getElementById('city-filter').innerHTML = '<option value="">Eroare la încărcare</option>';
            document.getElementById('faculty-filter').innerHTML = '<option value="">Eroare la încărcare</option>';
        });
}

document.getElementById('search-btn').addEventListener('click', searchAssociations);
document.getElementById('reset-btn').addEventListener('click', resetFilters);

function searchAssociations() {
    const searchTerm = document.getElementById('search-input').value.trim();
    const city = document.getElementById('city-filter').value;
    const facultyId = document.getElementById('faculty-filter').value;
    const year = document.getElementById('year-filter').value;

    fetch('api/search_associations.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            searchTerm,
            city,
            facultyId,
            year
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayAssociations(data.data);
        } else {
            document.getElementById('search-results').innerHTML = `<p>${data.error}</p>`;
        }
    })
    .catch(error => {
        console.error('Eroare la căutare:', error);
        document.getElementById('search-results').innerHTML = '<p>A apărut o eroare la căutare.</p>';
    });
}

function resetFilters() {
    document.getElementById('search-input').value = '';
    document.getElementById('city-filter').selectedIndex = 0;
    document.getElementById('faculty-filter').selectedIndex = 0;
    document.getElementById('year-filter').value = '';

    document.getElementById('search-results').innerHTML = '';
}

function loadFacultyDropdown() {
  fetch('api/get_faculties.php')
    .then(response => response.json())
    .then(data => {
      if (data.success && Array.isArray(data.data)) {
        const facultySelect = document.getElementById('faculty-filter');
        const citySelect = document.getElementById('city-filter');
        const cities = new Set();

        data.data.forEach(faculty => {
          // Adaugă facultăți
          const option = document.createElement('option');
          option.value = faculty.numeFacultate;
          option.textContent = faculty.numeFacultate;
          facultySelect.appendChild(option);

          // Colectează orașe distincte
          if (faculty.oras) cities.add(faculty.oras);
        });

        // Populează orașele unice
        [...cities].sort().forEach(city => {
          const option = document.createElement('option');
          option.value = city;
          option.textContent = city;
          citySelect.appendChild(option);
        });
      } else {
        console.warn('Nu s-au putut încărca facultățile.');
      }
    })
    .catch(error => console.error('Eroare la încărcarea facultăților:', error));
}

// Apelează funcția la inițializare
document.addEventListener('DOMContentLoaded', loadFacultyDropdown);

document.addEventListener("DOMContentLoaded", () => {
  const dropdown = document.querySelector(".custom-dropdown");
  const toggleBtn = dropdown.querySelector(".dropdown-toggle");
  const menu = document.getElementById("faculties-dropdown");

  toggleBtn.addEventListener("click", () => {
    dropdown.classList.toggle("active");
  });

  document.addEventListener("click", e => {
    if (!dropdown.contains(e.target)) {
      dropdown.classList.remove("active");
    }
  });

  fetch('api/get_faculties.php')
    .then(res => res.json())
    .then(data => {
      if (!data.success || !data.data) {
        menu.innerHTML = "<p style='padding:10px;'>Eroare la încărcare</p>";
        return;
      }

      menu.innerHTML = ''; // Golește înainte de populare

      data.data.forEach(faculty => {
        const btn = document.createElement("button");
        btn.textContent = faculty.numeFacultate;
        btn.onclick = () => showSection(faculty.idFacultate); // adaptează la funcția ta
        menu.appendChild(btn);
      });
    })
    .catch(err => {
      console.error("Eroare fetch:", err);
      menu.innerHTML = "<p style='padding:10px;'>Eroare la încărcare</p>";
    });
});

function displayAssociations(associations) {
    const container = document.getElementById('search-results');
    container.innerHTML = '';

    if (!associations || associations.length === 0) {
        container.innerHTML = '<p>Nu s-au găsit asociații.</p>';
        return;
    }

    associations.forEach(a => {
        const card = document.createElement('div');
        card.className = 'association-card'; // adaugă stil în CSS pentru acest card dacă vrei

        card.innerHTML = `
            <h3>${a.numeAsociatie || 'Fără nume'} ${a.acronim ? `(${a.acronim})` : ''}</h3>
            <p><strong>Facultate:</strong> ${a.numeFacultate || '-'}</p>
            <p><strong>Oraș:</strong> ${a.oras || '-'}</p>
            <p><strong>An înființare:</strong> ${a.anInfiintare || '-'}</p>
            <p><strong>Email:</strong> ${a.email || '-'}</p>
        `;

        container.appendChild(card);
    });
}

document.getElementById('search-btn').addEventListener('click', function (e) {
    e.preventDefault();
    searchAssociations();
});


function populateDropdown(dropdownId, options) {
    const dropdown = document.getElementById(dropdownId);
    dropdown.innerHTML = '<option value="">Toate</option>';
    
    // Verificăm dacă opțiunile sunt valide
    if (!Array.isArray(options)) {
        console.error('Opțiunile pentru dropdown nu sunt un array:', options);
        return;
    }

    options.forEach(option => {
        // Verificăm structura fiecărei opțiuni
        const optionValue = option.value || option.id || option;
        const optionText = option.text || option.nume || option;
        
        // Creăm elementul option corect
        const opt = document.createElement('option');
        opt.value = optionValue;
        opt.textContent = optionText; // Folosim textContent în loc de innerHTML
        dropdown.appendChild(opt);
    });
}

function filterEvents() {
    const type = document.getElementById('event-type-filter').value;
    const startDate = document.getElementById('event-start-date').value;
    const endDate = document.getElementById('event-end-date').value;
    const location = document.getElementById('event-location-filter').value;

    fetch('api/filter_events.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            type,
            startDate,
            endDate,
            location
        })
    })
    .then(response => response.json())
    .then(data => {
        displayEvents(data);
    });
}

// Adaugati la initializarea paginii
document.addEventListener('DOMContentLoaded', function() {
    initFilters();
    
    // incarca evenimentele initiale
    fetch('api/get_events.php')
        .then(response => response.json())
        .then(data => {
            displayEvents(data);
        });
});
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('formular-eveniment');

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch('api/adauga_eveniment.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      console.log('Răspuns server:', data);
      alert("Evenimentul a fost adăugat cu succes!");

      // Resetare formular după trimitere
      form.reset();
    })
    .catch(error => {
      console.error('Eroare:', error);
      alert("A apărut o eroare la trimitere.");
    });
  });
});
document.addEventListener('DOMContentLoaded', function () {
  const deleteForm = document.getElementById('formular-stergere-eveniment');

  deleteForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(deleteForm);

    fetch('api/sterge_eveniment.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      console.log('Răspuns server:', data);
      alert("Evenimentul a fost șters cu succes!");

      // Resetare formular după trimitere
      deleteForm.reset();
    })
    .catch(error => {
      console.error('Eroare:', error);
      alert("A apărut o eroare la ștergere.");
    });
  });
});






