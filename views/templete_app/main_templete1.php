<?php

  use App\Pharmacie;
  use App\Permission;
  $pharmacie = (new Pharmacie())->findOne($_GET['ph']);
  $permission = new Permission();
  if (!$session->isConnected() || $pharmacie === null || !$pharmacie) {
    $session->logout();
    header('Location: /login');
  }

  $nom = $session->getNom();
  $prenom = $session->getPrenom();

  $role = $session->getRole();

  if (!($permission->getUser_per($session->getUserCode()) && $permission->getUser_per($_GET['ph']))) {
    
    $url = $session->isProprioConnected() ? '/dashboard_proprietaire' : '/login';
    if ($session->isProprioConnected()) :
        $url = '/dashboard_proprietaire';
    else :
        $session->logout();
        $url = '/login';
    endif;
    header('Location: '.$url);
  }

  if ($role !== "proprietaire") :
    $code_pharmacie = $session->getCodePharmacie();
    $urlpharmacie = '/pharmaciemgmt?a='.$code_pharmacie;
  else :
    $urlpharmacie = '/pharmacie';
  endif;


  $currentPage = trim($_SERVER['REQUEST_URI'], '/');

    $currentPage = parse_url($currentPage, PHP_URL_PATH);

    function currentPageActive($uri, $class, $currentPage) {
        if (is_array($uri)) :
            echo in_array($currentPage, $uri) ? $class : "text-gray-700 hover:bg-gray-50";
        else :
            echo $currentPage === $uri ? $class : "text-gray-700 hover:bg-gray-50";
        endif;
    }

    $active = 'text-blue-600  bg-blue-50';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'WelcomPage' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="<?= $css ?? '' ?>">
  	<link rel="shortcut icon" type="image/png" href="/assets/img/logo.png"/>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
    <script src="<?= $js ?? '' ?>"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(0 0% 100%)',
                        foreground: 'hsl(222.2 84% 4.9%)',
                        card: 'hsl(0 0% 100%)',
                        'card-foreground': 'hsl(222.2 84% 4.9%)',
                        popover: 'hsl(0 0% 100%)',
                        'popover-foreground': 'hsl(222.2 84% 4.9%)',
                        primary: 'hsl(221.2 83.2% 53.3%)',
                        'primary-foreground': 'hsl(210 40% 98%)',
                        secondary: 'hsl(210 40% 96%)',
                        'secondary-foreground': 'hsl(222.2 84% 4.9%)',
                        muted: 'hsl(210 40% 96%)',
                        'muted-foreground': 'hsl(215.4 16.3% 46.9%)',
                        accent: 'hsl(210 40% 96%)',
                        'accent-foreground': 'hsl(222.2 84% 4.9%)',
                        destructive: 'hsl(0 84.2% 60.2%)',
                        'destructive-foreground': 'hsl(210 40% 98%)',
                        border: 'hsl(214.3 31.8% 91.4%)',
                        input: 'hsl(214.3 31.8% 91.4%)',
                        ring: 'hsl(221.2 83.2% 53.3%)',
                        warning: 'hsl(38 92% 50%)',
                        'warning-foreground': 'hsl(48 96% 89%)'
                    }
                }
            }
        }
  </script>
    
</head>
<body class="bg-white">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="w-64 bg-white border-r h-screen flex flex-col fixed z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
            <div class="p-6 border-b">
                <div class="flex flex-col items-center">
                    <div class="flex flex-row mr-6">
                      	<img src="/assets/img/logo.png" width="65" alt="logo" />
                        <h1 class="text-xl font-bold text-gray-900 mt-3 ms-2"><?= $pharmacie['nom'] ?? 'WillPharma' ?></h1>
                    </div>
                    <div class="flex items-center mt-3 p-2 w-full bg-blue-300/20 rounded-md" style="font-family:corbel">
                      	<div style="flex:3;">
                          <h6 class="text-blue-900 text-capitalize text-sm fw-bold" style="margin: 0;"><?= $role ?></h6>
                          <h6 class="text-blue-600 text-sm" style="margin: 0"><?= $nom.' '.$prenom ?></h6>
                      	</div>
                      	<?php if ($session->isProprioConnected()) : ?>
                      	<div style="flex:1;">
                          	<a href="/dashboard_proprietaire" title="Pharmacies" class="flex items-center px-1 py-2 text-sm font-medium bg-blue-300/40 hover:bg-blue-300/80 rounded-md">
                                <i data-lucide="file-text" class="mr-2 h-5 w-5"></i>
                                Phar.
                            </a>
                      	</div>
                      	<?php endif; ?>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 p-4 space-y-2">
                <a href="/dashboard?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("dashboard", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="layout-dashboard" class="mr-3 h-4 w-4"></i>
                    Tableau de bord
                </a>
                <?php if ($session->isUserConnected()) : ?>
                <a href="/facture?ph=<?= $_GET['ph'] ?>&fc=" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("facture", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="file-text" class="mr-3 h-4 w-4"></i>
                    Factures
                </a>
                
                <?php endif; ?>

                <a href="/vente?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("vente", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="trending-up" class="mr-3 h-4 w-4"></i>
                    Ventes
                </a>

                <a href="/produits?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive(["produits", "modifier_produit"], $active, $currentPage) ?> rounded-md">
                    <i data-lucide="package" class="mr-3 h-4 w-4"></i>
                    Produits
                </a>

                <?php if ($session->isProprioConnected()) : ?>
                
                <a href="/teams?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("teams", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="users" class="mr-3 h-4 w-4"></i>
                    Équipes
                </a>

                <a href="/convention?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("convention", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="users" class="mr-3 h-4 w-4"></i>
                    Conventions
                </a>
                
                <a href="/comptabilite?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive(["comptabilite", "inventaire", "rapport", "liste_inventaire", "detail_inventaire"], $active, $currentPage) ?> rounded-md">
                    <i data-lucide="calculator" class="mr-3 h-4 w-4"></i>
                    Comptabilité
                </a>
                <a href="/alertes?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("alertes", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="alert-triangle" class="mr-3 h-4 w-4"></i>
                    Alertes
                </a>
                <?php endif; ?>
                <a href="/settings?ph=<?= $_GET['ph'] ?>" class="flex items-center px-3 py-2 text-sm font-medium <?php currentPageActive("settings", $active, $currentPage) ?> rounded-md">
                    <i data-lucide="settings" class="mr-3 h-4 w-4"></i>
                    Paramètres
                </a>
                <button id="deconnexion" class="border-t flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-md w-full">
                    <i data-lucide="log-out" class="mr-3 h-4 w-4"></i>
                    Déconnexion
                </button>
            </nav>
            
            <!-- <div class="p-4 border-t">
                
            </div> -->
        </div>
      
		

        <!-- Main Content -->
        <div id="main" class="flex-1 p-8 bg-gradient-to-br from-slate-900 via-blue-900 to-black md:ml-64">
          	<div class="flex justify-between items-center mb-6 md:hidden" id="block-menu-toggle">
              <button id="menu-toggle" class="p-2 text-white">
                  <i data-lucide="menu" class="h-6 w-6"></i>
              </button>
            </div>
            <div class="flex justify-between items-center mb-6 hidden md:grid sticky top-0 z-40" id="block-menu-toggle-md">
              <button id="menu-toggle-md" class="p-2 text-white">
                  <i data-lucide="menu" class="h-6 w-6"></i>
              </button>
            </div>
            <div class="max-w-7xl mx-auto">
                <script src="https://cdn.jsdelivr.net/npm/axios@1.9.0/dist/axios.min.js"></script>
                
                <?= $content ?? '' ?>
                
            </div>
        </div>
    </div>
  <style>
    .menulong{
    	margin-left: 250px;
      	transition: .3s ease-in-out;
    }
    .main-full {
        display: block !important;
        transition: .3s ease-in-out;
    }
  </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        lucide.createIcons();
      
      	$(document).on('click', '#menu-toggle', function () {
          	$('#sidebar').toggleClass('-translate-x-full');
          	$('#block-menu-toggle').toggleClass('menulong');
        });

        $(document).on('click', '#menu-toggle-md', function () {
          	$('#sidebar').toggleClass('hidden fixed');
            $('#main').toggleClass('md:ml-64');
        });

        $(document).on('scroll', function() {
          	var scroll = $(window).scrollTop();
          	if (scroll > 0) {
              	$('#block-menu-toggle-md').addClass('bg-blue/40 backdrop-blur-sm');
            } else {
              	$('#block-menu-toggle-md').removeClass('bg-blue/40 backdrop-blur-sm');
            }
        });
        
        $(document).on('click', '#deconnexion', function(e){
            window.location.replace('/deconnexion');
        })
    
    </script>
</body>
</html>

