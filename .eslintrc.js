module.exports = {
  // https://eslint.org/docs/user-guide/configuring#configuration-cascading-and-hierarchy
  // This option interrupts the configuration hierarchy at this file
  root: true,

  parserOptions: {
    parser: '@babel/eslint-parser',
    sourceType: 'module' // Allows for the use of imports
  },

  env: {
    browser: true,
    es2020: true
    // 'vue/setup-compiler-macros': true
  },
  extends: [
    'eslint:recommended',
    'plugin:vue/vue3-essential', // Priority A: Essential (Error Prevention)
    'plugin:vue/vue3-strongly-recommended', // Priority B: Strongly Recommended (Improving Readability)
    'plugin:vue/vue3-recommended', // Priority C: Recommended (Minimizing Arbitrary Choices and Cognitive Overhead)
    'prettier',
    'airbnb-base'
  ],

  rules: {
    // allow debugger during development only
    'no-debugger': process.env.NODE_ENV === 'production' ? 'error' : 'off',

    semi: ['warn', 'always'],
    indent: ['warn', 2, {
      SwitchCase: 1
    }],
    'no-plusplus': 'off',
    'import/no-unresolved': 'off',
    'no-console': [
      'warn',
      {
        allow: [
          'warn',
          'error',
          'debug'
        ]
      }
    ],
    'no-underscore-dangle': 'off',
    'func-names': ['warn', 'as-needed'],
    'no-param-reassign': 'off',
    'default-case': 'off',
    'comma-dangle': ['error', 'never'],
    'eol-last': 'off',
    'vue/multi-word-component-names': ['off'],
    'vue/max-attributes-per-line': ['warn', {
      singleline: 3,
      multiline: 1
    }],
    'import/extensions': ['warn', 'ignorePackages'],
    'vue/script-indent': ['error', 2, {
      baseIndent: 0,
      switchCase: 1,
      ignores: []
    }],
    'vue/html-indent': ['error', 2, {
      attribute: 1,
      baseIndent: 1,
      closeBracket: 0,
      alignAttributesVertically: true,
      ignores: []
    }]
  }
};
