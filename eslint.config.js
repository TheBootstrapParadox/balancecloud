import js from '@eslint/js';
import prettier from 'eslint-config-prettier/flat';
import vue from 'eslint-plugin-vue';
import globals from 'globals';
import tseslint from 'typescript-eslint';

export default [
  { ignores: ['vendor/', 'node_modules/', 'public/', 'storage/', 'bootstrap/', 'documentation/'] },
  js.configs.recommended,
  ...vue.configs['flat/recommended'],
  prettier,
  {
    files: ['**/*.{js,ts,vue}'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      globals: { ...globals.browser }
    },
    rules: {
      // allow debugger during development only
      'no-debugger': process.env.NODE_ENV === 'production' ? 'error' : 'off',

      semi: ['warn', 'always'],
      indent: ['warn', 2, { SwitchCase: 1 }],
      'no-console': ['warn', { allow: ['warn', 'error', 'debug'] }],
      'func-names': ['warn', 'as-needed'],
      'comma-dangle': ['error', 'never'],
      'vue/multi-word-component-names': 'off',
      'vue/max-attributes-per-line': ['warn', { singleline: 3, multiline: 1 }],
      'vue/script-indent': ['error', 2, { baseIndent: 0, switchCase: 1, ignores: [] }],
      'vue/html-indent': ['error', 2, {
        attribute: 1,
        baseIndent: 1,
        closeBracket: 0,
        alignAttributesVertically: true,
        ignores: []
      }]
    }
  },
  { files: ['**/*.ts'], languageOptions: { parser: tseslint.parser } },
  // .vue files keep vue-eslint-parser and hand TypeScript blocks to the TS parser.
  { files: ['**/*.vue'], languageOptions: { parserOptions: { parser: tseslint.parser } } },
  { files: ['utils/**', '*.config.js'], languageOptions: { globals: { ...globals.node } } }
];
