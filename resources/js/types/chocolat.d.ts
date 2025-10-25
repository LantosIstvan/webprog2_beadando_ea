declare module 'chocolat' {
    /**
     * A Chocolat.js beállításait leíró interfész.
     * A teljes listáért lásd a Chocolat.js dokumentációját.
     */
    interface ChocolatOptions {
        imageSize?: 'contain' | 'cover' | 'default';
        loop?: boolean;
        fullScreen?: boolean;
        container?: HTMLElement | string;
        // Itt további opciókat is megadhatsz a dokumentáció alapján.
    }

    /**
     * Inicializálja a Chocolat lightboxot a megadott elemeken.
     * @param elements Az elemek listája (pl. linkek), amelyeken a lightboxot aktiválni kell.
     * @param options A Chocolat viselkedését testreszabó beállítások.
     */
    function init(elements: NodeListOf<Element> | Element[], options?: ChocolatOptions): void;

    export default init;
}
