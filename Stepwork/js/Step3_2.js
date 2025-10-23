function savePlan(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Plan.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
            // A response to say if it's updated or not
 //           alert(response);
        }
    });   
}

function saveDevelop(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Develop.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveSee(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/See.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveOpen(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Open.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveMountain(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Mountain.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveDeeper(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Deeper.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveCommitments(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Commitments.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function savePromises(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Promises.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

function saveMarker_Comments(object){   
    $.ajax({
        url: '/Stepwork/Ajax/6/Marker_Comments.php',
        data: 'content=' + object.value,
        cache: false,
        error: function(e){
            alert(e);
        },
        success: function(response){
        }
    });   
}

