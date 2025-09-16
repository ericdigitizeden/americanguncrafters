<?php include('include/header.php'); ?>
   <br><br><br>
   <!-- Breadcrumbs -->
   <div class="top_panel_title top_panel_style_1 title_present breadcrumbs_present scheme_original">
      <div class="top_panel_title_inner top_panel_inner_style_1">
         <div class="content_wrap">
            <h1 class="page_title">Contact us</h1>
            <div class="breadcrumbs">
               <a class="breadcrumbs_item home" href="#">Home</a> <span class="breadcrumbs_delimiter"></span>
               <span class="breadcrumbs_item current">Contact us</span>
            </div>
         </div>
      </div>
   </div>
   <!-- /Breadcrumbs -->
   <!-- Page Content -->
   <div class="page_content_wrap page_paddings_no">
      <div class="content">
         <article class="post_item post_item_single">
            <section class="post_content" style="background-color: #fff">
               <!-- Contact Us Today -->
               <div class="content_wrap">
                  <div class="empty_space height_6_75em"></div>
                  <h2 class="sc_form_title sc_item_title" style="color: #000">
                     Contact <span class="thin"> Us Today</span>
                  </h2>
                  <div class="sc_form_descr sc_item_descr">
                     <p class="margin_bottom_null">Your email address will not be published.</p>
                     <p> Required fields are marked *</p>
                  </div>
                  <div style="margin: 0 auto;display: table; width: 70%;">
                     <form method="post" action="formSubmit">
                        <input type="hidden" name="submit" value="submit">
                        <div class="sc_form_item sc_form_field label_over">
                           <input type="text" name="name" placeholder="Name">
                        </div>
                        <div class="sc_form_item sc_form_field label_over">
                           <input type="text" name="email" placeholder="E-mail">
                        </div>
                        <div class="sc_form_item sc_form_field label_over">
                           <input type="text" name="phone" placeholder="Phone">
                        </div>
                        <div class="sc_form_item sc_form_message label_over">
                           <textarea name="message" placeholder="Message"></textarea>
                        </div>
                        <br>
                        <button type="submit" style="margin: 0 auto;display: table;">Send Message</button>
                     </form>
                  </div>
                  <div class="empty_space height_8_7em"></div>
               </div>
               <!-- /Contact Us Today -->
            </section>
         </article>
      </div>
   </div>
   <!-- /Page Content -->
<?php include('include/footer.php'); ?>