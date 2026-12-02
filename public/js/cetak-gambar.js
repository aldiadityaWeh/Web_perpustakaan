let sedangMemprosesGambar = false;

window.downloadAsImage = async (elementId, fileName = 'gambar.png', options = {}) => {
    if (sedangMemprosesGambar) return;

    const element = document.getElementById(elementId);
    if (!element || typeof html2canvas === 'undefined') {
        console.error('Elemen target atau library html2canvas tidak tersedia.');
        return;
    }

    const baseName = String(fileName || 'gambar')
        .trim()
        .replace(/[\\/:*?"<>|]+/g, '-')
        .replace(/\.png$/i, '') || 'gambar';
    const safeName = `${baseName}.png`;

    sedangMemprosesGambar = true;

    try {
        const canvas = await html2canvas(element, {
            scale: 3,
            backgroundColor: '#ffffff',
            useCORS: true,
            logging: false,
            ...options,
        });

        const link = document.createElement('a');
        link.download = safeName;

        const blob = canvas.toBlob
            ? await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'))
            : null;

        if (blob) {
            const url = URL.createObjectURL(blob);
            link.href = url;
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        } else {
            link.href = canvas.toDataURL('image/png');
            document.body.appendChild(link);
            link.click();
            link.remove();
        }
    } catch (err) {
        console.error('Terjadi kesalahan saat memproses gambar:', err);
    } finally {
        sedangMemprosesGambar = false;
    }
};
