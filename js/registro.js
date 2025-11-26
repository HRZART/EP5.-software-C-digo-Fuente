    document.addEventListener('DOMContentLoaded', function() {
        const mainContainer = document.getElementById('main-container');
        const backToHomeLink = document.getElementById('back-to-home');
        
        if (backToHomeLink) {
            backToHomeLink.addEventListener('click', function(event) {
                event.preventDefault(); 
                const destination = this.href;
                
                mainContainer.classList.add('slide-out');
                
                setTimeout(() => {
                    window.location.href = destination;
                }, 600);
            });
        }
    });