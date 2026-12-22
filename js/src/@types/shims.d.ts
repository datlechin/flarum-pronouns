export {};

declare module 'flarum/common/models/User' {
  export default interface User {
    pronouns: () => string | null;
  }
}
