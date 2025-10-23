     var wrapper = document.getElementById("signature-pad");
        var clearButton = wrapper.querySelector("[data-action=clear]");
        var canvas = wrapper.querySelector("canvas");
        var signaturePad = new SignaturePad(canvas, {
          backgroundColor: 'rgb(255, 255, 255)'
        });

  $("#triggerSave").click(function(){
		
    var dataURL = signaturePad.toDataURL();
		$("#hiddenSignature").val(signaturePad.toDataURL("image/png").replace("data:image/png;base64,", ""));
    
    var hiddenSignature = $("#hiddenSignature").val();
    
    var formData = new FormData();
		formData.append('hiddenSignature',hiddenSignature);
   formData.append('foo','bar');
    
		$.ajax({ 
			
			type: "POST", 
			url: "/echo/html", 
			enctype: 'multipart/form-data',
			contentType: false,
			processData: false,  // Important!	
			data: formData , 
			success: function(msg) { 
      	alert(' all good ' + msg);
       }
     });
        

  });
