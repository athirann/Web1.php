<!doctype html>
<html lang="en" class="has-navbar-fixed-top">
	<head>
		<meta charset="UTF-8" />
		<title>Appelle Musik</title>
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css"
/>

   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
   <?=link_tag('assets/style.css')?>

     <style>



    .search input[type="text"] {
      width: 180%;
      padding: 5px;
      border-radius: 30px;
      
    }
    
    .dropdown-content {
            display: none;
            position: absolute;
            background-color: #133;
            z-index: 1;
            min-width: auto;
            max-height: 300px; /* Hauteur maximale */
            overflow-y: auto; /* Défilement vertical */
        }
        .dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.8em; 
        }
        .dropdown-content a:hover {
            background-color: green;
        }
        nav ul li:hover .dropdown-content {
            display: block;
        }

  </style>

	</head>
	<body>
		<main class='container'>
			<nav>
  <ul>
  
    <li class="search">

<form method="GET">
  <input type="text" name="query" placeholder="Rechercher...">
</form>

  </ul>
  <ul>
  <li>
                    <?=anchor('albums','Albums');?>
                    <div class="dropdown-content">
                    <a href="?query=rock">Rock</a>
                    <a href="?query=Pop">Pop</a>
                    <a href="?query=Chanson Française">Française</a>
                    <a href="?query=Metal">Metal</a>
                    <a href="?query=Folk-Rock">Folk-Rock</a>
                    <a href="?query=Hard Rock">Hard Rock</a>
                    <a href="?query=Thrash Metal">Thrash Metal</a>
                    <a href="?query=Stoner Rock">Stoner Rock</a>
                    <a href="?query=Electronic">Electronic</a>
                    <a href="?query=Alternative Rock">Alternative Rock</a>
                    <a href="?query=Alternative">Alternative</a>
                    <a href="?query=Southern Rock">Southern Rock</a>
                    <a href="?query=Funk Metal">Funk Metal</a>
                    <a href="?query=Swing">Swing</a>
                    <a href="?query=Blues">Blues</a>
                    <a href="?query=Gothic Rock">Gothic Rock</a>
                    <a href="?query=Classic Rock">Classic Rock</a>
                    <a href="?query=Indie">Indie</a>
                    <a href="?query=Celtic">Celtic</a>
                    <a href="?query=Funk">Funk</a>
                    <a href="?query=Jazz">Jazz</a>
                    <a href="?query=Punk Rock">Punk Rock</a>
                    <a href="?query=Country">Country</a>
                    <a href="?query=R&B">R&B</a>
                    <a href="?query=Hardcore">Hardcore</a>

                    </div>
                </li>
  <li><?=anchor('artistes','Artistes');?></li>
  <li><?=anchor('chanson','Chanson');?></li>


   <?php if($this->session->userdata('logged_in')){ ?>
  <li><?php echo anchor('playlist','Playlist'); ?></li>

  <li><?php echo anchor('user/logout','Deconnexion');?></li>
  <li>Bonjour, <?= $this->session->userdata('prenom'); ?>!</li>
   
  <?php }else{ ?>
  <li> <?php  echo anchor('user/create','Inscription'); ?> </li>    
      
  <li> <?php echo anchor('user/auth','Se connecter'); ?> </li> 
    <?php } ?>
  <br>

</ul>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</nav>
