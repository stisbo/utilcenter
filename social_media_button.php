<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .social-float-container {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column-reverse;
            align-items: center;
            gap: 10px;
        }

        .social-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transform: translateY(15px) scale(0.8);
            pointer-events: none;
        }

        .social-icon.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .social-icon:hover {
            transform: translateY(-2px) scale(1.08);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .social-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .social-facebook {
            background: #1877F2;
        }

        .social-instagram {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        }

        .social-whatsapp {
            background: #25D366;
        }

        .social-tiktok {
            background: #000000;
        }

        .social-main-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #8B5CF6;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
            transition: all 0.3s ease;
            border: none;
            outline: none;
        }

        .social-main-btn:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.6);
            background: #7C3AED;
        }

        .social-main-btn.active {
            transform: rotate(45deg);
        }

        .social-main-btn svg {
            width: 24px;
            height: 24px;
            fill: #FFFFFF;
            transition: transform 0.3s ease;
        }

        /* Animación de entrada escalonada */
        .social-icon:nth-child(2) {
            transition-delay: 0.05s;
        }

        .social-icon:nth-child(3) {
            transition-delay: 0.1s;
        }

        .social-icon:nth-child(4) {
            transition-delay: 0.15s;
        }

        .social-icon:nth-child(5) {
            transition-delay: 0.2s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .social-float-container {
                bottom: 15px;
                left: 15px;
            }
            
            .social-main-btn {
                width: 44px;
                height: 44px;
            }
            
            .social-icon {
                width: 38px;
                height: 38px;
            }
            
            .social-icon svg {
                width: 18px;
                height: 18px;
            }
        }
    </style>
</head>
<body>

<div class="social-float-container">
    <!-- Botón principal -->
    <button class="social-main-btn" id="socialMainBtn" aria-label="Abrir redes sociales">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
        </svg>
    </button>

    <!-- Iconos de redes sociales -->
    <a href="https://www.tiktok.com/@aswanpapeleria?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon social-tiktok" aria-label="TikTok">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
        </svg>
    </a>

    <a href="https://www.instagram.com/papeleriaaswan?igsh=OGdubWM4YXp3MDNx" target="_blank" class="social-icon social-instagram" aria-label="Instagram">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7zm5.5-.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </svg>
    </a>

    <a href="https://wa.me/59172525801" target="_blank" class="social-icon social-whatsapp" aria-label="WhatsApp">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>

    <a href="https://www.facebook.com/AswanLibreriaYPapeleria/" target="_blank" class="social-icon social-facebook" aria-label="Facebook">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
        </svg>
    </a>
</div>

<script>
(function() {
    const mainBtn = document.getElementById('socialMainBtn');
    const socialIcons = document.querySelectorAll('.social-icon');
    let isOpen = false;

    mainBtn.addEventListener('click', function() {
        isOpen = !isOpen;
        
        if (isOpen) {
            mainBtn.classList.add('active');
            socialIcons.forEach(icon => {
                icon.classList.add('show');
            });
        } else {
            mainBtn.classList.remove('active');
            socialIcons.forEach(icon => {
                icon.classList.remove('show');
            });
        }
    });

    // Cerrar al hacer click fuera
    document.addEventListener('click', function(event) {
        const container = document.querySelector('.social-float-container');
        if (!container.contains(event.target) && isOpen) {
            isOpen = false;
            mainBtn.classList.remove('active');
            socialIcons.forEach(icon => {
                icon.classList.remove('show');
            });
        }
    });
})();
</script>

</body>
</html>
