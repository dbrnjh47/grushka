// jquery.bpopup.min.js
var bPopup = null;
function modal(obj) {
  if (typeof obj != "string") {
    obj = $(obj);
    obj = obj.data("modal-href");
  }

  if (bPopup != null) {
    bPopup.close();
  }

  bPopup =  $(obj).bPopup({
    follow: [true, true],
    //'positionStyle': "fixed",
    escClose: true,
  });
}

function modalIframe(obj) {
  src = $(obj).data("modal-src");
  if (typeof obj != "string") {
    obj = $(obj);
    obj = obj.data("modal-href");
  }

  if (bPopup != null) {
    bPopup.close();
  }

  
  console.log(src);
  bPopup =  $(obj).bPopup({
    follow: [true, true],
    //'positionStyle': "fixed",
    escClose: true,
    "content":"iframe", // image\iframe
    
    "loadUrl": src
  });
}