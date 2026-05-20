jQuery(document).ready( function() {
    $mo = jQuery;

    if($mo('input[name="reset_key"]').length == 0){
    var html = "<div id='mo_message' style='background-color: #f7f6f7;padding: 2%; display:none;'></div>";

    var button2=html+
                '<div class="woocommerce-Input woocommerce-Input " id="verify_div" hidden>'+
                    '<div class="woocommerce-Input woocommerce-Input">'+
                        '<input autocomplete="off"  style ="margin:10px 0 10px; width:auto" class="woocommerce-Input woocommerce-Input input-text" type="text" name="verify_field" '+
                            'id="verify_field" value="" placeholder="Enter Verification code here">'+
                    '</div>'+
                '</div>'+
                '<div class="woocommerce-form-row form-row" style="margin-top:1%">'+
                    '<div class="woocommerce-form-row ">'+
                        '<input type="button" style = "background-color: #3ba1da" value="'+mowcprvar.buttontext+'" '+
                            'class="woocommerce-Button button wp-element-button" id="mo_wc_send_otp_pass">'+
                        '<input type="submit" style ="margin-left:20px; display:none" value="Verify" class="woocommerce-Button button wp-element-button" id="mo_wc_verify_pass" disabled >'+
                    '</div></div>';

    if($mo(".woocommerce-ResetPassword").length>0) {
         $mo('label[for=user_login]').remove();
         $mo(".woocommerce-ResetPassword .woocommerce-Button").remove();
         $mo(button2).insertAfter('input[name="wc_reset_password"]');
         $mo("input#user_login").attr('placeholder',mowcprvar.phText);
         $mo('.lost_reset_password p:first').text(mowcprvar.resetLabelText);
    }

        $mo("#mo_wc_send_otp_pass").click(function(e){
            e.preventDefault();
            mo_wc_send_pass();
        });

        let ispassreset = false;
        $mo("#mo_wc_verify_pass").click(function(n) {
            if( ! ispassreset ){
                n.preventDefault();
            }
            var username =  $mo('[id^='+mowcprvar.fieldKey+']').val();
            var otp = $mo("#verify_field").val();
            let img   = "<div class='moloader'></div>";
            $mo("#mo_message").empty();
            $mo("#mo_message").append(img);
            $mo("#mo_message").show();
            $mo.ajax({
                url: mowcprvar.siteURL,
                type: "POST",
                data: { username: username, security: mowcprvar.nonce, otp_token:otp, action: mowcprvar.vaction },
                crossDomain: !0,
                dataType: "json",
                success: function (d) {
                    if (d.result == "success") {
                        ispassreset = true;
                        $mo("#mo_message").empty(), $mo("#mo_message").append(d.message), $mo("#mo_message").css({"background-color":"#dbfff7","color":"#008f6e"});
                        var forms = document.getElementsByClassName('woocommerce-ResetPassword');
                        var form = forms[0]; 
                        form.submit();
                    } else {
                        $mo("#mo_message").empty(), $mo("#mo_message").append(d.message), $mo("#mo_message").css({"background-color":"#ffefef","color":"#ff5b5b"});
                        ispassreset = false;
                    }
                },
                error: function (d) {
                    $mo("#mo_um_send_otp_pass").removeAttr("disabled");
                    $mo("#mo_message").empty(), $mo("#mo_message").append(d.message), $mo("#mo_message").css({"background-color":"#ffefef","color":"#ff5b5b"});
                }, 
            
            });
        });    
    } 
});

function mo_wc_send_pass() {
    var e = $mo('[id^='+mowcprvar.fieldKey+']').val();
    let img   = "<div class='moloader'></div>";

    $mo("#mo_message").empty();
    $mo("#mo_message").show();
    $mo("#mo_message").append(img);

    $mo.ajax( {
        url: mowcprvar.siteURL,
        type:"POST",
        data:{username:e,security:mowcprvar.nonce,action:mowcprvar.action.send},
        crossDomain:!0,
        dataType:"json",
        success:function(o){
            $mo("#mo_wc_send_otp_pass").removeAttr("disabled");
            if(o.result=="success"){
                $mo("#verify_div").show();
                $mo("#mo_wc_verify_pass").removeAttr("disabled").show();
                $mo("#mo_wc_send_otp_pass").attr("value","Resend OTP");
                $mo("#mo_message").empty(),$mo("#mo_message").append(o.message),
                $mo("#mo_message").css({"background-color":"#dbfff7","color":"#008f6e"});
            }else{
                $mo("#verify_div").hide();
                $mo("#mo_wc_verify_pass").hide();
                $mo("#mo_wc_send_otp_pass").attr("value", mowcprvar.buttontext);
                $mo("#mo_message").empty(),$mo("#mo_message").append(o.message),
                $mo("#mo_message").css({"background-color":"#ffefef","color":"#ff5b5b"});
            }
        },
        error:function(o){
        }
    });
}