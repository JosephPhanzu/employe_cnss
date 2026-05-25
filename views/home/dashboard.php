<?php

$title = "Dashboard | Welcome";

use App\Employe;
use App\Employeur;

new Employeur();
$employeurs = Employeur::getAll();

new Employe();
$employes = Employe::getAll();

$totalEmployeurs = is_array($employeurs) ? count($employeurs) : 0;
$totalEmployes = is_array($employes) ? count($employes) : 0;

$histogramme = [
    [
        'label' => 'Employeurs',
        'value' => $totalEmployeurs,
        'color' => 'from-blue-500 to-blue-700',
        'icon' => 'fa-building',
    ],
    [
        'label' => 'Employes',
        'value' => $totalEmployes,
        'color' => 'from-emerald-500 to-emerald-700',
        'icon' => 'fa-users',
    ],
];

$maxHistogramValue = max(array_column($histogramme, 'value')) ?: 1;

$itemShow = $session->hasRole('Admin') ? 4 : 3;

ob_start();
?>
    <h2 class="text-xl md:text-2xl font-semibold mb-6 flex items-center gap-2">
      <i class="fa-solid fa-chart-bar text-blue-600"></i>
      Tableau de bord
    </h2>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-<?= $itemShow ?> gap-4 md:gap-6 mb-6">
      <?php if ($session->hasRole('Admin')) : ?>
      <div class="bg-white p-4 rounded shadow flex items-center justify-between">
        <div>
          <h3 class="text-gray-500 text-sm">Employeurs</h3>
          <p class="text-xl md:text-2xl font-bold"><?= $totalEmployeurs ?></p>
        </div>
        <i class="fa-solid fa-building text-blue-600 text-xl md:text-2xl"></i>
      </div>
      <?php endif; ?>
      <div class="bg-white p-4 rounded shadow flex items-center justify-between">
        <div>
          <h3 class="text-gray-500 text-sm">Employés</h3>
          <p class="text-xl md:text-2xl font-bold"><?= $totalEmployes ?></p>
        </div>
        <i class="fa-solid fa-users text-green-600 text-xl md:text-2xl"></i>
      </div>

      <div class="bg-white p-4 rounded shadow flex items-center justify-between">
        <div>
          <h3 class="text-gray-500 text-sm">Cotisations</h3>
          <p class="text-xl md:text-2xl font-bold">30</p>
        </div>
        <i class="fa-solid fa-money-bill-wave text-yellow-600 text-xl md:text-2xl"></i>
      </div>

      <div class="bg-white p-4 rounded shadow flex items-center justify-between">
        <div>
          <h3 class="text-gray-500 text-sm">Bordereaux</h3>
          <p class="text-xl md:text-2xl font-bold">10</p>
        </div>
        <i class="fa-solid fa-file-invoice text-red-600 text-xl md:text-2xl"></i>
      </div>
    </div>

    <div class="bg-white p-4 md:p-6 rounded-2xl shadow-lg mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
          <h3 class="text-lg md:text-xl font-semibold text-gray-800">Histogramme des statistiques</h3>
          <p class="text-sm text-gray-500">Comparaison du nombre total des employeurs et des employes.</p>
        </div>
        <div class="inline-flex items-center gap-2 text-xs text-gray-500 bg-slate-50 px-3 py-2 rounded-lg border border-slate-100">
          <i class="fa-solid fa-chart-column text-blue-600"></i>
          Donnees recuperees depuis la base
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end min-h-[280px]">
        <?php foreach ($histogramme as $item): ?>
          <?php $height = max(18, (int) round(($item['value'] / $maxHistogramValue) * 100)); ?>
          <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 h-full flex flex-col justify-end">
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-700">
                  <i class="fa-solid <?= $item['icon'] ?>"></i>
                </span>
                <div>
                  <p class="text-sm text-gray-500"><?= $item['label'] ?></p>
                  <p class="text-2xl font-bold text-gray-800"><?= $item['value'] ?></p>
                </div>
              </div>
              <span class="text-xs font-medium text-gray-400">Total</span>
            </div>

            <div class="h-48 flex items-end">
              <div class="w-full rounded-2xl bg-white border border-slate-100 p-3 flex items-end">
                <div
                  class="w-full rounded-xl bg-gradient-to-t <?= $item['color'] ?> transition-all duration-500"
                  style="height: <?= $height ?>%; min-height: 3rem;"
                  role="img"
                  aria-label="<?= $item['label'] ?> : <?= $item['value'] ?>"
                ></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Chart -->
    <div class="bg-white p-6 rounded shadow">
      <h3 class="text-xl font-semibold mb-4">Cotisations par Employé</h3>
      <canvas id="cotisationChart"></canvas>
    </div>


    <script>
      $(document).ready(function() {
        // const employees = [
        //   { name: "Jean", salary: 1000, paid: true },
        //   { name: "Marie", salary: 1500, paid: false },
        //   { name: "Paul", salary: 2000, paid: true }
        // ];

        // function updateStats() {
        //   const totalEmployees = employees.length;
        //   const totalCotisations = employees.reduce((sum, emp) => sum + (emp.salary * 0.15), 0);

        //   document.getElementById('employesCount').textContent = totalEmployees;
        //   document.getElementById('cotisationsCount').textContent = totalCotisations + " $";
        // }


        const getEmployeur = async () => {

            const res = await axios.get('/get_stats');

            console.log(res.data.data);
            if (res.data.status === 'success') {
                
                // if (Array.isArray(res.data.data)){
                    var donnees = Object.values(res.data.data);
                    let all = Object.values(res.data.total);
                    let totalPages = Math.ceil(all.length / limitP);
                    // let session = res.data.session;
                    
                    // let actif = all.filter(employeur => employeur.statut === 'actif'),
                    //     inactif = all.filter(employeur => employeur.statut === 'inactif');
                    let totalEmployeur = donnees[0].total_empoyeur.length;
                    alert('totalEmployeur');
                    // $('#tot-employeur').text(all.length);
                    // $('#tot-actif').text(actif.length);
                    // $('#tot-inactif').text(inactif.length);
                    
                    renderChart(donnees);

                // }else{
                //     alert("Erreur : Données reçues non valides." + res.data.message);
                // }
            }
            else{
                $('#render-data').html('<div class="alert alert-warning opacity-75 rounded-lg">'+res.data.message+'</div>');
            }
        }


        function renderChart(donnees) {
          const ctx = document.getElementById('cotisationChart').getContext('2d');

          const names = donnees.map(emp => emp.nom);
          const cotisations = donnees.map(emp => emp.montant);

          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: names,
              datasets: [{
                label: 'Cotisations ($)',
                data: cotisations,
                borderWidth: 1
              }]
            },
            options: {
              responsive: true
            }
          });
        }

        // updateStats();
        getEmployeur();
      });
    </script>


<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
