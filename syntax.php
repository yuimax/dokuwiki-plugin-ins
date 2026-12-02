<?php
/**
 * DokuWiki Plugin ins (Syntax Component)
 *
 * Enables <ins>underline</ins> tag
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  yuimax
 */

class syntax_plugin_ins extends DokuWiki_Syntax_Plugin {

    /**
     * このプラグインのタイプ
     */
    public function getType() {
        return 'formatting';
    }

    /**
     * 入れ子を許可するタイプ
     * formatting : 太字・斜体・下線・等幅など
     * substition : リンク・絵文字・自動置換など
     * disabled   : nowiki など
     */
    public function getAllowedTypes() {
        return array('formatting', 'substition', 'disabled');
    }

    /**
     * ソート順（優先順位）
     * 小さい数字ほど優先度が高い
     */
    public function getSort() {
        return 150;
    }

    /**
     * 開始パターンの登録
     */
    public function connectTo($mode) {
        $this->Lexer->addEntryPattern('<ins>(?=.*?</ins>)', $mode, 'plugin_ins');
    }

    /**
     * 終了パターンの登録
     */
    public function postConnect() {
        $this->Lexer->addExitPattern('</ins>', 'plugin_ins');
    }

    /**
     * マッチした内容の処理
     */
    public function handle($match, $state, $pos, Doku_Handler $handler) {
        switch ($state) {
            case DOKU_LEXER_ENTER:
                return array($state, '');

            case DOKU_LEXER_UNMATCHED:
                // 中身のテキストを通常のcdataとして処理させる
                $handler->_addCall('cdata', array($match), $pos);
                return false;

            case DOKU_LEXER_EXIT:
                return array($state, '');
        }
        return false;
    }

    /**
     * レンダリング
     */
    public function render($format, Doku_Renderer $renderer, $data) {
        if ($format !== 'xhtml') {
            return false;
        }

        list($state, ) = $data;

        switch ($state) {
            case DOKU_LEXER_ENTER:
                $renderer->doc .= '<ins>';
                break;

            case DOKU_LEXER_EXIT:
                $renderer->doc .= '</ins>';
                break;
        }
        return true;
    }
}
