<section id="inner-headline">
     <div class="container">
       <div class="row">
         <div class="span4">
           <div class="inner-heading">
             <h2>Contactanos</h2>
           </div>
         </div>
         <div class="span8">
           <ul class="breadcrumb">
             <li><a href="<?=path()?>Nicradioinstalaciones.html"><i class="icon-home"></i></a><i class="icon-angle-right"></i></li>
             <li class="active">Contacto</li>
           </ul>
         </div>
       </div>
     </div>
   </section>
   <section id="content">
     <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d931.6773526457796!2d-89.63578097083415!3d20.924007649128463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m5!1s0x8f567217985c8c43%3A0xf884049cbeeb8932!2sCalle+135+589%2C+San+Antonio+Xluch+I%2C+97290+M%C3%A9rida%2C+Yuc.!3m2!1d20.9240915!2d-89.6356158!4m3!3m2!1d20.9240614!2d-89.6350794!5e0!3m2!1ses-419!2smx!4v1548726058592" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>

     <div class="container">
       <div class="row">
         <div class="span12">
           <h4>Póngase en contacto con nosotros rellenando el siguiente <strong>formulario de contacto</strong></h4>.

           <form action="" method="post" role="form" class="contactForm">
             <div id="sendmessage">Your message has been sent. Thank you!</div>
             <div id="errormessage"></div>

             <div class="row">
               <div class="span4 form-group">
                 <input type="text" name="name" class="form-control" id="name" placeholder="Nombre" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                 <div class="validation"></div>
               </div>
               <div class="span4 form-group">
                 <input type="email" class="form-control" name="email" id="email" placeholder="Correo electronico" data-rule="email" data-msg="Please enter a valid email" />
                 <div class="validation"></div>
               </div>
               <div class="span4 form-group">
                 <input type="text" class="form-control" name="subject" id="subject" placeholder="Asunto" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                 <div class="validation"></div>
               </div>
               <div class="span12 margintop10 form-group">
                 <textarea class="form-control" name="message" rows="12" data-rule="required" data-msg="Por favor escibe un mensaje para nosotros" placeholder="Por favor escribe un mensaje para nosotros"></textarea>
                 <div class="validation"></div>
                 <p class="text-center">
                   <button class="btn btn-large btn-theme margintop10" type="submit">Enviar</button>
                 </p>
               </div>
             </div>
           </form>
         </div>
       </div>
     </div>
   </section>
   <footer>
