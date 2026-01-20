<?php
    class MainController extends Controller{
        public function start(){
            try{
                //afficher pokemon 
                $pokemons = Pokemon::getPokemon();
                $rand = rand(0, count($pokemons)-1);

                //capturer pokemon
                if (isset($_POST["capture"])) {
                   Pokemon::capturePokemon($_POST["capture"]);
                   
                   }
                //    liberer pokemon
                   if (isset($_POST["liberer"])){
                       Pokemon::delivrerPokemon($_POST["liberer"]);
                    }
                       
                    $showCapturedPokemon = Pokemon::showCapturedPokemon(); /*afficher pokemon capturé */
            }

            catch(Exception $e){
                echo $e->getMessage();
            }

            // On importe la vue de la page correspondante, qui aura accès à nos variables créées plus haut
            require(__DIR__ . "/../views/index.php");
        } 
    }
?>