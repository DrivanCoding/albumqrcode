function execute_form_ajax(idform) {

  $('#' + idform).submit(function (event) {
    // Empêcher le formulaire de soumettre normalement
    event.preventDefault();
    let names_input = []
    var form_action = $(this).attr("action")

    // Récupérer les données du formulaire
    var formData =new FormData($('#' + idform)[0])// $(this).serialize();
     console.log("formulaire en soumission!...");
     console.log(formData);
    // Envoyer les données en POST à un fichier PHP
    jQuery.ajax({
      type: 'POST',
      url: form_action, // Remplacez 'traitement.php' par le chemin de votre fichier PHP de traitement
      data: formData,
      processData: false,  // Empêchez jQuery de traiter les données
      contentType: false, 
      success: function (response) {
        var $inputs = $('#' + idform).find('input, textarea, select')

        $inputs.each(function () {
          console.log($(this).attr("name"))
          $(this).parent("div").find("span").empty()
          $(this).removeClass("border-danger")
        });
        // Gérer la réponse du serveur
        console.log(response)
        response = JSON.parse(response)
        // reponse de sucess
        if (response.status == 200) {
          if (response.hasOwnProperty("redirect")) {
            window.location.href = response.redirect
          }else{
            swal("Successed!",response.message, "success")
            setTimeout(() => {
              window.location.reload()
            }, 1000);
          }
        } else {
          console.log(response);
          // erreur lies a la logique ou a la securiter 
          if (response.status == 400) {
            swal(response.error, "", "error")
          } else {
          // erreur lies regle des champs de formulaire 
            var $inputs = $('#' + idform).find('input, textarea, select')

            response = response.error
            $inputs.each(function () {
              console.log($(this).attr("name"))
              if (response.hasOwnProperty($(this).attr("name"))) {
                $(this).addClass("border-danger")
                $(this).parent("div").append("<span class='text-danger ' >" + response[$(this).attr("name")] + "</span>")
              }

            });
          }       // Faire d'autres actions en fonction de la réponse
        }
      },
      error: function (xhr, status, error) {
        // Gérer les erreurs de la requête AJAX
        console.error(xhr.responseText); // Afficher l'erreur dans la console
      }
    });
  });
} 

function change_statut_entitie_ajax(route_activeted) {
 console.log("activation  declanche ...")
    // Envoyer les données en POST à un fichier PHP
    $.ajax({
      type: 'GET',
      url: route_activeted, // Remplacez 'traitement.php' par le chemin de votre fichier PHP de traitement
      data: {},
      success: function (response) {
      
        response = JSON.parse(response)
        // reponse de sucess
        if (response.status == 200) {
          
          swal("Successed!", response.message, "success")
          setTimeout(() => {
            window.location.reload()
          }, 1000);
          
        } else {
          console.log(response);
          // erreur lies a la logique ou a la securiter 
          if (response.status == 400) {
            swal("Activeted failed", response.message, "error")
          } else {
            swal("Activeted failed", response.message, "error")
           
          }       // Faire d'autres actions en fonction de la réponse
        }
      },
      error: function (xhr, status, error) {
        // Gérer les erreurs de la requête AJAX
        console.error(xhr.responseText); // Afficher l'erreur dans la console
      }
    });

  } 

  function charge_data_for_modal(route_get_element,id_form_modal,id_modal){

    $.ajax({
      type: 'GET',
      url: route_get_element, // Remplacez 'traitement.php' par le chemin de votre fichier PHP de traitement
      data: {},
      success: function (response) {
      
        response = JSON.parse(response)
        // reponse de sucess
        if (response.status == 200) {
          console.log(response);

          var $inputs = $('#' + id_form_modal).find('input, textarea, select')

          $inputs.each(function () {
            console.log($(this).attr("name"))
            $(this).val(response.data[$(this).attr("name")])
          });
          $('#'+id_modal).modal('show');
          
        } else {
          console.log(response);
          // erreur lies a la logique ou a la securiter 
          if (response.status == 400) {
            swal("Operation failed", response.message, "error")
          } else {
            swal("Operation failed", response.message, "error")
           
          }       // Faire d'autres actions en fonction de la réponse
        }
      },
      error: function (xhr, status, error) {
        // Gérer les erreurs de la requête AJAX
        console.error(xhr.responseText); // Afficher l'erreur dans la console
      }
    });

  }



  function delete_entitie_ajax(route_deleted) {
    console.log("activation  declanche ...")

    swal({
      title: "Are you sure?",
      text: "Your will not be able to recover this imaginary file!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    },
    function(){
      // Envoyer les données en POST à un fichier PHP
      $.ajax({
        type: 'GET',
        url: route_deleted, // Remplacez 'traitement.php' par le chemin de votre fichier PHP de traitement
        data: {},
        success: function (response) {
        
          response = JSON.parse(response)
          // reponse de sucess
          if (response.status == 200) {
            
            swal("Deleted!", response.message, "success")
            setTimeout(() => {
              window.location.reload()
            }, 1000);
            
          } else {
            console.log(response);
            // erreur lies a la logique ou a la securiter 
            if (response.status == 400) {
              swal("deleted failed", response.message, "error")
            } else {
              swal("deleted failed", response.message, "error")
             
            }       // Faire d'autres actions en fonction de la réponse
          }
        },
        error: function (xhr, status, error) {
          // Gérer les erreurs de la requête AJAX
          console.error(xhr.responseText); // Afficher l'erreur dans la console
        }
      });
    });
       
   
     } 

   


function add_product_in_card(route_get_product) {

   // Envoyer les données en POST à un fichier PHP
   $.ajax({
    type: 'GET',
    url: route_get_product, // Remplacez 'traitement.php' par le chemin de votre fichier PHP de traitement
    data: {},
    success: function (response) {
    let panier=[]
      response = JSON.parse(response)
      // reponse de sucess
      if (response.status == 200) {
     
        // Utilisation de la fonction pour vérifier si le cookie existe et récupérer sa valeur
 panier = getCookie('panier');
console.log(response);
// Vérification si le cookie existe
if(!is_product_in_cart(response.data.code)){
  response.data.qty=1
if (panier !== null) {
  // Le cookie existe, afficher sa valeur
  console.log('La valeur du cookie est :', panier);
  panier=JSON.parse(panier)
  panier.push(response.data)
  chaineJSON = JSON.stringify(panier);
  setCookie('panier', chaineJSON);
} else {
  // Le cookie n'existe pas
  panier=[]
  
  panier.push(response.data)
  chaineJSON = JSON.stringify(panier);
  setCookie('panier', chaineJSON);
}
}
      $("#count_panier")[0].innerText=JSON.parse(getCookie('panier')).length
      } else {
        console.log(response);
        // erreur lies a la logique ou a la securiter 
        if (response.status == 400) {
          swal("deleted failed", response.message, "error")
        } else {
          swal("deleted failed", response.message, "error")
         
        }       // Faire d'autres actions en fonction de la réponse
      }
    },
    error: function (xhr, status, error) {
      // Gérer les erreurs de la requête AJAX
      console.error(xhr.responseText); // Afficher l'erreur dans la console
    }
  });

  
}

// Fonction pour récupérer la valeur d'un cookie en fonction de son nom
function getCookie(nom) {
  // Création d'une expression régulière pour rechercher le nom du cookie dans la chaîne des cookies
  var nomCookie = nom + "=";
  var cookies = decodeURIComponent(document.cookie).split(';');
  
  // Parcourir tous les cookies
  for (var i = 0; i < cookies.length; i++) {
      var cookie = cookies[i].trim();
      
      // Vérifier si le cookie commence par le nom spécifié
      if (cookie.indexOf(nomCookie) === 0) {
          // Le cookie a été trouvé, retourner sa valeur
          return cookie.substring(nomCookie.length, cookie.length);
      }
  }
  
  // Le cookie n'a pas été trouvé, retourner null
  return null;
}
// Fonction pour ajouter un nouveau cookie avec une durée d'expiration
function setCookie(nom, valeur, joursExpiration) {
    var dateExpiration = new Date();
    dateExpiration.setTime(dateExpiration.getTime() + (joursExpiration * 24 * 60 * 60 * 1000));
    var expiration = "expires=" + dateExpiration.toUTCString();
    document.cookie = nom + "=" + valeur + ";" + expiration + ";path=/";
}
function is_product_in_cart(id_product) {
  panier = getCookie('panier');
  console.log(id_product);
  // Vérification si le cookie existe
  if (panier !== null) {
    // Le cookie existe, afficher sa valeur
    console.log('La valeur du cookie est :', panier);
    panier=JSON.parse(panier)
    for (let i = 0; i < panier.length; i++) {
        if(panier[i].code==id_product){
          return true
        }
      
    }
  }
  return false 
}
function remove_product_in_cart(code_product){
  panier = getCookie('panier');
  console.log(code_product);
  k=0

  // Vérification si le cookie existe
  if (panier !== null) {
    // Le cookie existe, afficher sa valeur
    console.log('La valeur du cookie est :', panier);
    panier=JSON.parse(panier)
    for (let i = 0; i < panier.length; i++) {
        if(panier[i].code==code_product){
          k=i
        }
      
    }
    console.log(k);
    console.log(panier);
    panier.splice(k,1)
    console.log(panier);
    chaineJSON = JSON.stringify(panier);
  setCookie('panier', chaineJSON);
    window.location.reload()
  }
 
}

function modify_qty(code_product,qty) {
  panier = getCookie('panier');
  console.log(code_product);
  k=0

  // Vérification si le cookie existe
  if (panier !== null) {
    // Le cookie existe, afficher sa valeur
    console.log('La valeur du cookie est :', panier);
    panier=JSON.parse(panier)
    for (let i = 0; i < panier.length; i++) {
        if(panier[i].code==code_product){
          panier[i].qty=qty
          }
      
    }
    chaineJSON = JSON.stringify(panier);
  setCookie('panier', chaineJSON);
  console.log(panier);
  }
}

function total_montant_cart() {
  panier = getCookie('panier');
  
  let montant=0
  // Vérification si le cookie existe
  if (panier !== null) {
    
    // Le cookie existe, afficher sa valeur
    console.log('La valeur du cookie est :', panier);
    panier=JSON.parse(panier)
    for (let i = 0; i < panier.length; i++) {
        montant+=panier[i].qty*panier[i].prix_vente
      
    }
    return montant+"XAF"
  }
}









$(document).ready(function(){    

  // fonction de la carte page 
  $("[id='txt_qty]'").on("change",(e)=>{
    code=e.target.name
    qty=e.target.value
    modify_qty(code,qty)
  });
  $("[id='add_qty']").on("click",(e)=>{
    code=e.target.parentElement.parentElement.children[1].name
    qty=e.target.parentElement.parentElement.children[1].value
    console.log(qty)
    modify_qty(code,qty)


  });
  $("[id='rm_qty']").on("click",(e)=>{
    code=e.target.parentElement.parentElement.children[1].name
    qty=e.target.parentElement.parentElement.children[1].value
    console.log(qty)
    modify_qty(code,qty)

  });

  // setInterval(() => {
    if($("[id='totPriceCarte']")[0]) {
    $("[id='totPriceCarte']")[0].innerText=total_montant_cart();
    $("[id='totPriceCarte']")[1].innerText=total_montant_cart();
  }
  // }, 1000);
});