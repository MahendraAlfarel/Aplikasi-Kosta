function zoomImage(img) {
    const src = img.src;
    const overlay = document.createElement('div');
    overlay.className = 'room-zoom-overlay';
    overlay.onclick = function() { document.body.removeChild(overlay); };
    
    const zoomedImg = document.createElement('img');
    zoomedImg.src = src;
    
    overlay.appendChild(zoomedImg);
    document.body.appendChild(overlay);
}