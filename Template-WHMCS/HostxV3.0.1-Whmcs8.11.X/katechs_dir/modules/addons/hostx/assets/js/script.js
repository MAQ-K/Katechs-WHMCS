jQuery(document).ready(function () {
	jQuery('.topnav-right a.bar-icon').on('click',function(){
	  jQuery('.right-menu-admin').toggle();
	});
	jQuery('.topnav-right a.bar-icon').click( function(e){
		e.stopPropagation();
	});
	jQuery('.right-menu-admin').click( function(e) {
		e.stopPropagation(); 
	 });
	jQuery('body').click( function() {
		jQuery('.right-menu-admin').hide();
	});
  activeurlinput($('[name="url_type"]').val());
  jQuery('[name="url_type"]').on('change', function () {
      activeurlinput($(this).val());
  });
  jQuery(document).click(function() {
      jQuery('.iconDropDown').hide();	
	});
  jQuery('.iconDropDown li').click(function () {
        var iconname = jQuery(this).attr('data');
        setTimeout(function () {
          jQuery('#iconname').val(iconname);
          jQuery('.iconDropDown').hide();
            jQuery('.selectedIcon').html('<i class="fa ' + iconname + '"></i> &nbsp; ' + iconname);
        }, 500);
  });

  jQuery('#sco_meta_language').on('change',function(){
    var lang =  jQuery(this).val();
    var input_name = ['keywords','description','robots','og_title','og_description','og_type'];
    jQuery.ajax({
      type: "POST",
      url: '',
      dataType: "json",
      data:{
         'form_data':{'language' :lang },
         'class':'HostxPage',
         'method':'get_seo_content_ajax'
        },
      success: function (data) {
         if(typeof data.id != "undefined"){
          jQuery.each(input_name,function(ind,vals){
            if(['description','og_description'].indexOf(vals) != -1 ){
              jQuery( 'textarea[name='+vals+']' ).val(data[vals]);
            }else if(vals == 'robots'){
              $('select[name="robots"] option[value='+data[vals]+']').prop('selected',true);
            }else{
             $('input[name='+vals+']').val(data[vals]);
            }
          });
         }else{
          jQuery.each(input_name,function(ind,names){
            if(['description','og_description'].indexOf(names) != -1 ){
               jQuery( 'textarea[name='+names+']' ).val("");
            }else if(names == 'robots'){
              $('select[name="robots"] option[value=0]').prop('selected',true);
            }else{
             $('input[name='+names+']').val("");
            }
          });
         }
      },
    }); 
  });
	jQuery('body').on('click', '.growl-close', function(){
		jQuery(this).parent().remove();
	});
  /* V.2.2.0 */
    jQuery('#icon_menu').on('click',function(){
      jQuery('.font-awsome-li-icon-list li').removeClass('active-font');
      var iconData = jQuery('#icon_menu').val();
      jQuery('.font-awsome-li-icon-list li').each(function(){
        var iconname = jQuery(this).attr('data');
        if(iconname == iconData){
          jQuery(this).addClass("active-font");
        }
      });
      jQuery("#modal-choose-menu-icon").modal('show');
    });
    jQuery('#iconname').on('click',function () {
      var iconSelected = jQuery('#iconname').val();
      jQuery('.font-awsome-li-icon-list li').each(function(){
        var iconname = jQuery(this).attr('data');
        if(iconname == iconSelected){
          jQuery(this).addClass("active-font");
        }
      });
      jQuery("#modal-choose-menu-icon-side").modal("show");
    });

    jQuery('#modal-choose-menu-icon').on('hidden.bs.modal', function (e) {
      jQuery(this)
        .find("input")
         .val('')
         .end();
         //jQuery('#searchMenuIcon').keyup();
         jQuery('.tv-search-result-ul-tm li').removeClass("activeSelected");
    });
    jQuery('#modal-choose-menu-icon-side').on('hidden.bs.modal', function (e) {
      jQuery(this)
        .find("input")
         .val('')
         .end();
         //jQuery('#searchMenuIcon').keyup();
         jQuery('.tv-search-result-ul-tm li').removeClass("activeSelected");
    });
    jQuery(document).click(function() {
      jQuery('.iconDropDown').hide();	
    }); 
    /**********************  V3.0.0 ***************************/
    jQuery(document).on('click','.top-menu-icon-ul li',function () {
        var imagespath = jQuery("#imageSystemPath").val();
        var iconname = jQuery(this).attr('data');
        var icontype = jQuery(this).attr('data-type');
        jQuery("#icon_type_menu").val(icontype);
        jQuery("#icon_menu").val(iconname);
        jQuery("#selectedIconData").removeClass("custom-image-icon");
        jQuery("#icon_menu").removeClass("custom-predefine-icon");
        if(icontype == '0'){
          jQuery('#selectedIconData').html('<i class="fa '+iconname+'"></i>');
        }else if(icontype == '1'){
          jQuery("#selectedIconData").addClass("custom-image-icon");
          jQuery('#selectedIconData').html('<i class="'+iconname+'"></i>');
        }else if(icontype == '2'){
          jQuery("#icon_menu").addClass("custom-predefine-icon");
          jQuery('#selectedIconData').html('<img src="'+imagespath+''+iconname+'">');
        }		
        jQuery('.top-menu-icon-ul li').removeClass('active-font');
        jQuery(this).addClass('active-font');
        jQuery("#modal-choose-menu-icon").modal('hide');	
    });
    jQuery('.side-menu-icon-ul li').click(function () {
        var imagespath = jQuery("#imageSystemPath").val();
        var iconname = jQuery(this).attr('data');
        var icontype = jQuery(this).attr('data-type');
        jQuery("#iconname").val(iconname);
        jQuery("#selectedIconData").removeClass("custom-image-icon");
        if(icontype == '0'){
          jQuery('#selectedIconData').html('<i class="fa '+iconname+'"></i>');
        }else if(icontype == '1'){
          jQuery("#selectedIconData").addClass("custom-image-icon");
          jQuery('#selectedIconData').html('<i class="'+iconname+'"></i>');
        }else if(icontype == '2'){
          jQuery('#selectedIconData').html('<img src="'+imagespath+''+iconname+'">');
        }		
        jQuery('.side-menu-icon-ul li').removeClass('active-font');
        jQuery(this).addClass('active-font');
        jQuery("#modal-choose-menu-icon-side").modal('hide');	
    });
    /********** Gallery Upload Features  ************/
    jQuery('form#images').on('submit',(function(e) {
        e.preventDefault();
        const formImages = document.getElementById("images");
        var formData0 = new FormData(formImages);
        jQuery.ajax({
          type:'POST',
          url:"",
          data:formData0,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'images');
                getGalleryImagesAccordingly('images','images_gallery');
            }, 2000);              
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'images');
                getGalleryImagesAccordingly('images','images_gallery');
            }, 2000); 
          }
        });
    }));
    jQuery('form#layouttwo').on('submit',(function(e) {
      e.preventDefault();
      const formImages02 = document.getElementById("layouttwo");
      var formData02 = new FormData(formImages02);
      jQuery.ajax({
        type:'POST',
        url:"",
        data:formData02,
        contentType:false,
        cache:false,
        processData:false,
        success:function(data){
          var JsonParse = jQuery.parseJSON(data);
          jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
          setTimeout(function(){
              jQuery('.growl').fadeOut(300);
              jQuery('.growl').remove();
              removeUpload(e,'layouttwo');
              getGalleryImagesAccordingly('layouttwo','images_gallery_2');
          }, 2000);              
        },
        error: function(data){
          var JsonParse = jQuery.parseJSON(data);
          jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
          setTimeout(function(){
              jQuery('.growl').fadeOut(300);
              jQuery('.growl').remove();
              removeUpload(e,'layouttwo');
              getGalleryImagesAccordingly('layouttwo','images_gallery_2');
          }, 2000); 
        }
      });
  }));
  jQuery('form#layoutthree').on('submit',(function(e) {
    e.preventDefault();
    const formImages03 = document.getElementById("layoutthree");
    var formData03 = new FormData(formImages03);
    jQuery.ajax({
      type:'POST',
      url:"",
      data:formData03,
      contentType:false,
      cache:false,
      processData:false,
      success:function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutthree');
            getGalleryImagesAccordingly('layoutthree','images_gallery_3');
        }, 2000);              
      },
      error: function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutthree');
            getGalleryImagesAccordingly('layoutthree','images_gallery_3');
        }, 2000); 
      }
    });
  }));
  jQuery('form#layoutfour').on('submit',(function(e) {
    e.preventDefault();
    const formImages04 = document.getElementById("layoutfour");
    var formData04 = new FormData(formImages04);
    jQuery.ajax({
      type:'POST',
      url:"",
      data:formData04,
      contentType:false,
      cache:false,
      processData:false,
      success:function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutfour');
            getGalleryImagesAccordingly('layoutfour','images_gallery_4');
        }, 2000);              
      },
      error: function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutfour');
            getGalleryImagesAccordingly('layoutfour','images_gallery_4');
        }, 2000); 
      }
    });
  }));
  jQuery('form#layoutfive').on('submit',(function(e) {
    e.preventDefault();
    const formImages05 = document.getElementById("layoutfive");
    var formData05 = new FormData(formImages05);
    jQuery.ajax({
      type:'POST',
      url:"",
      data:formData05,
      contentType:false,
      cache:false,
      processData:false,
      success:function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutfive');
            getGalleryImagesAccordingly('layoutfive','images_gallery_5');
        }, 2000);              
      },
      error: function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutfive');
            getGalleryImagesAccordingly('layoutfive','images_gallery_5');
        }, 2000); 
      }
    });
  }));
  jQuery('form#layoutsix').on('submit',(function(e) {
    e.preventDefault();
    const formImages06 = document.getElementById("layoutsix");
    var formData06 = new FormData(formImages06);
    jQuery.ajax({
      type:'POST',
      url:"",
      data:formData06,
      contentType:false,
      cache:false,
      processData:false,
      success:function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutsix');
            getGalleryImagesAccordingly('layoutsix','images_gallery_6');
        }, 2000);              
      },
      error: function(data){
        var JsonParse = jQuery.parseJSON(data);
        jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
        setTimeout(function(){
            jQuery('.growl').fadeOut(300);
            jQuery('.growl').remove();
            removeUpload(e,'layoutsix');
            getGalleryImagesAccordingly('layoutsix','images_gallery_6');
        }, 2000); 
      }
    });
  }));
    jQuery('form#banners').on('submit',(function(e) {
        e.preventDefault();
        const formBanner = document.getElementById("banners");
        var formData = new FormData(formBanner);
        jQuery.ajax({
            type:'POST',
            url:"",
            data:formData,
            contentType:false,
            cache:false,
            processData:false,
            success:function(data){
              var JsonParse = jQuery.parseJSON(data);
              jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
              setTimeout(function(){
                  jQuery('.growl').fadeOut(300);
                  jQuery('.growl').remove();
                  removeUpload(e,'banners');
                  if(jQuery("#banner-images-tab").length == '1'){
                      jQuery(".ajax-call").trigger('click');
                  }else{
                      getGalleryImagesAccordingly('banners','banner-images-tab');
                  }
              }, 2000);              
            },
            error: function(data){
              var JsonParse = jQuery.parseJSON(data);
              jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
              setTimeout(function(){
                  jQuery('.growl').fadeOut(300);
                  jQuery('.growl').remove();
                  removeUpload(e,'banners');
                  if(jQuery("#banner-images-tab").length == '1'){
                    jQuery(".ajax-call").trigger('click');
                  }else{
                      getGalleryImagesAccordingly('banners','banner-images-tab');
                  }
              }, 2000); 
            }
        });
    }));
    jQuery('form#caticons').on('submit',(function(e) {
      e.preventDefault();
      const formcatIcon = document.getElementById("caticons");
      var formData1 = new FormData(formcatIcon);
      jQuery.ajax({
          type:'POST',
          url:"",
          data:formData1,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'caticons');
                if(jQuery("#group-icon-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('caticons','group-icon-tab');
                }
            }, 2000);              
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'caticons');
                if(jQuery("#group-icon-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('caticons','group-icon-tab');
                }
            }, 2000); 
          }
      });
    }));
    jQuery('form#menu_icons').on('submit',(function(e) {
      e.preventDefault();
      const formmenuIcon = document.getElementById("menu_icons");
      var formData2 = new FormData(formmenuIcon);
      jQuery.ajax({
          type:'POST',
          url:"",
          data:formData2,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'menu_icons');
                if(jQuery("#predefined-icon").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('menu_icons','predefined-icon');
                }
            }, 2000);
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'menu_icons');
                if(jQuery("#predefined-icon").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('menu_icons','predefined-icon');
                }
            }, 2000); 
          }
      });
    }));
    jQuery('form#domain_icons').on('submit',(function(e) {
      e.preventDefault();
      const formdomainIcon = document.getElementById("domain_icons");
      var formData3 = new FormData(formdomainIcon);
      jQuery.ajax({
          type:'POST',
          url:"",
          data:formData3,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'domain_icons');
                getGalleryImagesAccordingly('domain_icons','domain_gallery');
            }, 2000);              
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'domain_icons');
                getGalleryImagesAccordingly('domain_icons','domain_gallery');
            }, 2000); 
          }
      });
    }));
    jQuery('form#og_images').on('submit',(function(e) {
      e.preventDefault();
      const formogIcon = document.getElementById("og_images");
      var formData4 = new FormData(formogIcon);
      jQuery.ajax({
          type:'POST',
          url:"",
          data:formData4,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'og_images');
                if(jQuery("#og-images-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('og_images','og-images-tab');
                }
            }, 2000);              
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'og_images');
                if(jQuery("#og-images-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('og_images','og-images-tab');
                }
            }, 2000); 
          }
      });
    }));
    jQuery('form#testimonial_images').on('submit',(function(e) {
      e.preventDefault();
      const formtestIcon = document.getElementById("testimonial_images");
      var formData5 = new FormData(formtestIcon);
      jQuery.ajax({
          type:'POST',
          url:"",
          data:formData5,
          contentType:false,
          cache:false,
          processData:false,
          success:function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'testimonial_images');
                if(jQuery("#testimonial-images-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('testimonial_images','testimonial-images-tab');
                }
            }, 2000);              
          },
          error: function(data){
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-error growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
                removeUpload(e,'testimonial_images');
                if(jQuery("#testimonial-images-tab").length == '1'){
                  jQuery(".ajax-call").trigger('click');
                }else{
                  getGalleryImagesAccordingly('testimonial_images','testimonial-images-tab');
                }
            }, 2000); 
          }
      });
    }));
    jQuery("#enable_discount_home_first,#enable_discount_home_second,#enable_discount_price_v2,#enable_discount_price_t1,#enable_discount_price_v3,#enable_discount_price_dedicated,#enable_discount_product_page,#enable_colors_front_end").change(function() {
        var dataUpdate = jQuery(this).attr("name");
        if(jQuery(this).prop('checked')){
          var statusVal = 'on';
        }else{
          var statusVal = 'off';
        }
        jQuery.ajax({
          type: "POST",
          url: '',
          data:{
            'discountManagercalls':'true',
            'updateDiscountSetting': 'yes',
            'settingField':dataUpdate,
            'settingStatus':statusVal,
            },
          success: function (data) {
            var JsonParse = jQuery.parseJSON(data);
            jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">'+JsonParse.status+'!</div><div class="growl-message">'+JsonParse.msg+'</div></div>');
            setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
            }, 2000);
          },                                 		         
        });
    });
});
function activeurlinput(url_type) {
    jQuery('.url_input').hide();
    jQuery('.url_type_' + url_type).show();
}
function wgsPanelClose(obj){
  jQuery('.panel-collapse.in').collapse('hide');
  jQuery(obj).parent().parent().next('.panel-collapse:not(".in")').collapse('show');
}
function wgsPanelCloseSeoPage(obj){
	jQuery('.panel-collapse.in').collapse('hide');
	jQuery(obj).next('.panel-collapse:not(".in")').collapse('show');
}

function wgsShowCaption(obj){
  var selectVal = jQuery(obj).val();
  var lengthGetExtraDetails = jQuery("#menuDetailsExtraData").length;
  if(selectVal == 0 || selectVal == 2){
    jQuery("#menuDetailsExtraData").addClass("hidden");
    jQuery("#menuDetailsMenuStyleData").addClass("hidden");
    if(selectVal == 2){
      jQuery("#main-menu-ext-data").addClass("hidden");
    }else{
      jQuery("#main-menu-ext-data").removeClass("hidden");
    }
  }else if(selectVal == 1){
    jQuery("#menuDetailsExtraData").removeClass("hidden");
    jQuery("#menuDetailsMenuStyleData").removeClass("hidden");
    jQuery("#main-menu-ext-data").addClass("hidden");
  }
  if(selectVal == 0){
    if(lengthGetExtraDetails > 0){
      jQuery("#singleButtonDiv").css('display','block');
    }else{
      jQuery("#singleButtonDiv").css('display','none');
    }
	  jQuery("#menuCaptions").css('display','block');
	  jQuery("#menu_parent_id").html('<option selected="" value="0">(none)</option>');
	  jQuery('#menu_parent_id').prop("disabled",true);
  }else{
		jQuery("#singleButtonDiv").css('display','block');
	  jQuery("#menuCaptions").css('display','none');
		jQuery.ajax({
			type: "POST",
			url: '',
			data:{
				 'parents':selectVal,
				 'getParentdata':'true',
				},
			success: function (data) {
			   jQuery('#menu_parent_id').html(data);
			   jQuery('#menu_parent_id').prop("disabled", false);
			},                                 		         
	  }); 
  }  
}

function getGroupProducts(gid,method){
  jQuery.ajax({
      type: "POST",
      url: '',
      data:{
         'gid':gid,
         'method': method,
        },
      success: function (data) {
         jQuery('.gproduct').remove();
         jQuery('#gproupProducts').after(data);             
      },
    });
}

function wgsHomeProductPage(pageType){
    jQuery.ajax({
      type: "POST",
      url: '',
      data:{
         'pageType':pageType,
         'method': 'getHomeProducts',
        },
      success: function (data) {
         jQuery('.gproduct').remove();
         jQuery('#gproupProducts').after(data);             
      },
    });	
}

function wgsInsertSampleContent(obj){
  var contentAdding = '<div class="container"><div class="row"><div class="col-sm-6"><div class="left"><h2><span>Sample</span> Banner</h2><h6>The best performance for online gaming</h6><p>Our Game dedicated server range offers gaming servers that are specially designed to host associated software, such as voice chat programs. With OVH dedicated servers, gamers can play their favourite online games without any limits in terms of performance and stability.</p><a class="button04 mt-4" href="#">Get started Now</a></div></div><div class="col-sm-6"><div class="right"><img src="{$WEB_ROOT}/templates/{$template}/banners/game-servers-hostx.webp"/></div></div></div></div>';
  var idOfEditorBlockEnglish = "editor-english";
  var contentBlocks = tinymce.get(idOfEditorBlockEnglish).getContent();
  if(contentBlocks == ''){
		tinymce.get(idOfEditorBlockEnglish).setContent(contentAdding);  
  }else{
	  alert('Banner Already have Html');
  }
}

function wgsChangeValueTextLabel(obj,vals){
	jQuery('#cht_id').text(vals);
}

function wgsDynmicTranslateContent(obj,callfor){
	jQuery("#modalBodyTranslation").html('');
	var inputTypeGet = jQuery(obj).prev().prop('tagName').toLowerCase();
	if(inputTypeGet == 'textarea'){
		var prevColumnName = jQuery(obj).prev("textarea").attr("name");
		if(prevColumnName == 'menu_caption' || prevColumnName == 'menu_side_description'){
			prevColumnName = jQuery(obj).prev("textarea").attr("menuid");
		}
		var prevDbColAttr = jQuery(obj).prev("textarea").attr("dbcolumn");
	}else if(inputTypeGet == 'input'){
		inputTypeGet = 'text';
		var prevColumnName = jQuery(obj).prev("input").attr("name");
		if(prevColumnName == 'menu_name' || prevColumnName == 'caption_button_name' || prevColumnName == 'name' || prevColumnName == 'menu_tag_line' || prevColumnName == 'menu_head_line' || prevColumnName == 'menu_bottom_sec_head_line' || prevColumnName == 'sub_menu_feature_text'){
			prevColumnName = jQuery(obj).prev("input").attr("menuid");
		}
		var prevDbColAttr = jQuery(obj).prev("input").attr("dbcolumn");
	}
	jQuery("#modalDynmicTranslation").find(".modal-title").html(jQuery(obj).attr("data-modal-title"));
	jQuery("#modalBodyTranslation").html('<div class="loaderCenterialize"><i class="fa fa-spinner spin"></i>');
	jQuery("#modalDynmicTranslation").modal("show");
	jQuery.ajax({
		type: "post",
		url: "",
		data: "transLationAjaxCalled=true&texttype="+inputTypeGet+"&columnName="+prevColumnName+"&pageCall="+callfor+"&relatedType="+prevDbColAttr,
		success: function (result) {
			jQuery("#modalBodyTranslation").html(result);
		}
	});
}
function wgsDynmicTranslateSubmitForm(obj){
	var formSerialize = jQuery("form#formDynmicTranslation").serialize();
	jQuery.ajax({
		type: "post",
		url: "",
		data: "transLationAjaxSaved=true&"+formSerialize,
		success: function (result) {
			jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">Success!</div><div class="growl-message">Your changes have been saved.</div></div>');
			jQuery("#modalBodyTranslation").html('');
			jQuery("#modalDynmicTranslation").modal("hide");
           setTimeout(function(){
                jQuery('.growl').fadeOut(300);
                jQuery('.growl').remove();
            }, 5000);
		}
	});
}
function wgsDynmicSetCookieEnjoyHint(obj,cookieFor){
	jQuery.ajax({
		type: "post",
		url: "",
		data: "setCookiesForEnjoyHint=true&cookiePage="+cookieFor,
		success: function (result) {
		}
	});
}
function readURL(input) {
  if (input.files && input.files[0]) {
    jQuery('.file-upload-image').attr('src','');
    var reader = new FileReader();
    reader.onload = function(e) {
      jQuery('.image-upload-wrap').hide();
      jQuery('.file-upload-image').attr('src', e.target.result);
      jQuery('.file-upload-content').show();
      jQuery('.image-title').html(input.files[0].name);
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    removeUpload();
  }
}
function removeUpload(obj,activeSec) {
  //jQuery('.file-upload-input').replaceWith(jQuery('.file-upload-input').clone());
  jQuery('input[name="'+activeSec+'"]').replaceWith(jQuery('input[name="'+activeSec+'"]').clone());
  jQuery('.file-upload-content').hide();
  jQuery('.image-upload-wrap').show();
}
function imageUploadData(obj,tagetUpload){
  jQuery("#full-page-loader-hostx").removeClass("hidden");
  jQuery("#"+tagetUpload).submit();
}
function getGalleryImagesAccordingly(galleryFolder,galleryId){
    //jQuery("#full-page-loader-hostx").removeClass("hidden");
    jQuery('#'+galleryId).find(".loaderAreaGallery").removeClass("hidden");
    jQuery('#'+galleryId).find(".gallery-show-area").html('');
    jQuery.ajax({
      type: "POST",
      url: '',
      data:{
        'imageGalleryAjax':'true',
        'fetchGalleryImages': 'yes',
        'galleryPath':galleryFolder,
        },
      success: function (data) {
        jQuery("#full-page-loader-hostx").addClass("hidden");
        jQuery('#'+galleryId).find(".loaderAreaGallery").addClass("hidden");
        jQuery('#'+galleryId).find(".gallery-show-area").html(data);
        jQuery('#'+galleryId).find("button.file-upload-btn").removeClass("hidden");         
      },
    });	 
}
function getProductsDataAccordingly(gidInfo,activeTabTrigger){
  jQuery("#full-page-loader-hostx").removeClass("hidden");
  jQuery('#'+activeTabTrigger).find(".loaderAreaGallery").removeClass("hidden");
  jQuery('#'+activeTabTrigger).find(".products-data-of-group").html('');
  jQuery.ajax({
    type: "POST",
    url: '',
    data:{
      'discountManagercalls':'true',
      'fetchProductDiscountData': 'yes',
      'groupId':gidInfo,
      },
    success: function (data) {
      jQuery("#full-page-loader-hostx").addClass("hidden");
      jQuery('#'+activeTabTrigger).find(".loaderAreaGallery").addClass("hidden");
      var JsonParse = jQuery.parseJSON(data);
      jQuery('#'+activeTabTrigger).find(".products-data-of-group").html(JsonParse.html_products);        
    },
  });
}
function wgsPanelAjaxCalldata(obj,pid){
  jQuery('.panel-collapse.in').collapse('hide');
  jQuery(obj).parent().parent().next('.panel-collapse:not(".in")').collapse('show');
  jQuery.ajax({
    type: "POST",
    url: '',
    data:{
      'discountManagercalls':'true',
      'fetchProductDataPanel': 'yes',
      'proId':pid,
      },
    success: function (data) {
      jQuery("#full-page-loader-hostx").addClass("hidden");
      var JsonParse = jQuery.parseJSON(data);
      jQuery('#collapseProduct'+pid).find(".panel-body").html(JsonParse.html_discount_data);        
    },
  });
}
function wgsSubmitDiscountData(obj,grpId){
  var formIdCreation = 'discount-form-submit-gid'+grpId;
  var formSerializeData = jQuery("form#"+formIdCreation).serialize();
    jQuery.ajax({
        type: "POST",
        url: "",
        data: formSerializeData,
        success: function (result) {
          jQuery('#growls').append('<div class="growl growl-notice growl-medium"><div class="growl-close">×</div><div class="growl-title">Success!</div><div class="growl-message">Your changes have been saved.</div></div>');
          setTimeout(function(){
              jQuery('.growl').fadeOut(300);
              jQuery('.growl').remove();
          }, 3000);
        }
    });
}
function wgsHostxPreviewRequest(obj,pageName,fullUrl){
  var assignedBlock = jQuery("#page_blocks").val();
  var styleRule = jQuery("#editor2").val();
  jQuery.ajax({
    type: "POST",
    url: "",
    data: {
      "previewPageAjaxCall":"true",
      "assignedBlock":assignedBlock,
      "styleUsed":styleRule,
      "pageName":pageName,
    },
    success: function (result) {
      window.open(fullUrl+'?hostxPagePreview=true','_blank');
    },
  });
}
function wgsPresetSettings(obj,action,preset,presetName){
  if(action == 'activate'){
  $pagesNames = 'index.php,cpanel-hosting.php,dedicated-server.php,developer-friendly.php,domain.php,enterprise-servers.php,game-servers.php,offers.php,plesk-hosting.php,ssl-certificate.php,,vps-hosting.php,vps-privatecloud.php,vps-publiccloud.php,web-hosting.php,website-design.php,windows-hosting.php,wordpress-hosting.php';
     if(confirm('Activate '+presetName+' will remove all the assigned block for following pages ['+ $pagesNames +'] and assign the following default block defined. You can check preview before activating.')){
        alert('ajax call be done later');
     }
  }
}
function wgsPresetPreviewSettings(obj,preset,title){
  jQuery('#presetAssigner').find('.modal-title').text(title);
  jQuery('#presetValued').val(preset);
  jQuery('#page_blocks_preset').val('');
  jQuery('.f-page-loader').removeClass('hidden');
  jQuery('.loader-modal').removeClass('hidden');
  jQuery('.page-blog-container').addClass('hidden');
  jQuery.ajax({
    type: "POST",
    url: "",
    data: {
      "previewPresetAjaxCall":"true",
      "preset":preset,
    },
    success: function (result) {
      jQuery('.f-page-loader').addClass('hidden');
      var JsonParse = jQuery.parseJSON(result);
      jQuery('.left-side-pages-list').html(JsonParse.pagesData);
      jQuery('#presetAssigner').modal('show');
      jQuery('.loader-modal').addClass('hidden');
    },
  });
}
function wgsToggleListBelow(obj){
  jQuery('.left-side-Pages').toggleClass('show');
}