document.addEventListener('DOMContentLoaded', () => {
    
    function hexToRgb(hex) {
        let shorthandRegex = /^#?([a-f\d])([a-f\d])([a-f\d])$/i;
        hex = hex.replace(shorthandRegex, (m, r, g, b) => r + r + g + g + b + b);
        let result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : null;
    }

    const root = document.documentElement;
    const computedStyle = getComputedStyle(root);
    const primaryStr = computedStyle.getPropertyValue('--primary').trim();
    const secondaryStr = computedStyle.getPropertyValue('--secondary').trim();

    if(primaryStr !== '') {
        const primaryRgb = hexToRgb(primaryStr);
        if(primaryRgb) root.style.setProperty('--primary-rgb', primaryRgb);
    }
    
    if(secondaryStr !== '') {
        const secondaryRgb = hexToRgb(secondaryStr);
        if(secondaryRgb) root.style.setProperty('--secondary-rgb', secondaryRgb);
    }

    const buttons = document.querySelectorAll('.cyber-btn');
    buttons.forEach((btn, index) => {
        btn.style.opacity = '0';
        btn.style.transform = 'translateY(20px)';
        btn.style.transition = `all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) ${0.12 * index}s`;
        
        requestAnimationFrame(() => {
            setTimeout(() => {
                btn.style.opacity = '1';
                btn.style.transform = 'translateY(0) translateZ(20px)';
                setTimeout(() => {
                    btn.style.transition = 'all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1)';
                }, 500 + (index * 120));
            }, 350);
        });

        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            btn.style.setProperty('--mouse-x', `${x}px`);
            btn.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    const card = document.querySelector('.glass');
    if (card) {
        card.addEventListener('mousemove', (e) => {
            requestAnimationFrame(() => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / centerY) * -8;
                const rotateY = ((x - centerX) / centerX) * 8;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                
                const glare = card.style.getPropertyValue('--glare-opacity');
                if (!glare) card.style.setProperty('--glare-opacity', '1');
            });
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            card.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1)';
            setTimeout(() => {
                card.style.transition = 'none';
            }, 600);
        });
        
        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.1s ease-out';
        });
    }

    const configAvatar = document.querySelector('.avatar');
    if (configAvatar) {
        configAvatar.addEventListener('dragstart', (e) => e.preventDefault());
    }
});
