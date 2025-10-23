// by Chtiwi Malek on CODICODE.COM

    // Get the canvas element and its 2d context
function DrawPic();
	var PlayerX;
    var Cnv = document.getElementById('myCanvas');
    var Cntx = Cnv.getContext('2d');
    
  var playerImg=new Image();
playerImg.onload=start;
playerImg.src="egg.png";
function start(){
    PlayerX = new Player();
}


{
    this.width = 30;
    this.height = 50;
    this.x = Cnv.width/4;
    this.y = Cnv.height/3*2;
    this.draw = function(){
        Cntx.drawImage(PlayerImg,this.x, this.y);
    }
}

function UploadPic() {
    
    // generate the image data
    var Pic = document.getElementById("myCanvas").toDataURL("image/png");
    Pic = Pic.replace(/^data:image\/(png|jpg);base64,/, "")

    // Sending the image data to Server
    $.ajax({
        type: 'POST',
        url: 'Save_Picture.aspx/UploadPic',
        data: '{ "imageData" : "' + Pic + '" }',
        contentType: 'application/json; charset=utf-8',
        dataType: 'json',
        success: function (msg) {
            alert("Done, Picture Uploaded."); 
        }
    });
}
