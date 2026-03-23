module.exports = {
  root: true,
  env: {
    node: true,
  },
  extends: [
    'plugin:vue/essential',
    '@vue/airbnb', // Mantém as boas práticas do Airbnb...
    'plugin:prettier/recommended' // ...mas deixa o Prettier ter a palavra final na formatação (DEVE ser o último da lista)
  ],
  parserOptions: {
    parser: '@babel/eslint-parser',
    requireConfigFile: false,
  },
  rules: {
    // Transforma erros de formatação em "Warnings" amarelos
    'prettier/prettier': 'warn',

    // Regras gerais
    'no-console': process.env.NODE_ENV === 'production' ? 'warn' : 'off',
    'no-debugger': process.env.NODE_ENV === 'production' ? 'warn' : 'off',

    // Desliga algumas regras chatas do Airbnb que costumam atrapalhar no Vue
    'import/prefer-default-export': 'off',
    'vue/multi-word-component-names': 'off',
    'import/extensions': 'off',
    'import/no-unresolved': 'off',
  },
  overrides: [
    {
      files: [
        '**/__tests__/*.{j,t}s?(x)',
        '**/tests/unit/**/*.spec.{j,t}s?(x)',
      ],
      env: {
        jest: true,
      },
    },
  ],
};
