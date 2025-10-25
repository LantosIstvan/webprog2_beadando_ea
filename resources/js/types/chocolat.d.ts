declare module 'chocolat' {
    /**
     * A Chocolat.js beállításait leíró interfész (magad uram, ha gyárilag nincs...).
     * A teljes listáért lásd a Chocolat.js dokumentációját:
     * https://chocolat.gitbook.io/chocolat/options
     */
    interface ChocolatOptions {
        container?: HTMLElement | string | Window;
        imageSize?: 'scale-down' | 'contain' | 'native' | 'cover';
        loop?: boolean;
        fullScreen?: boolean;
        // Itt további opciókat is megadhatsz a dokumentáció alapján,
        // de a mi oldalunk működéséhez ezek elegendőek.
    }

    /**
     * Inicializálja a Chocolat lightboxot a megadott elemeken.
     * @param elements Az elemek listája (pl. linkek), amelyeken a lightboxot aktiválni kell.
     * @param options A Chocolat viselkedését testreszabó beállítások.
     */
    function init(elements: NodeListOf<Element> | Element[], options?: ChocolatOptions): void;

    export default init;
}
