import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';

export default [
  new Extend.Admin()
    .setting(() => ({
      setting: 'datlechin-pronouns.pronouns_prefix',
      type: 'text',
      label: app.translator.trans('datlechin-pronouns.admin.settings.prefix_label'),
      help: app.translator.trans('datlechin-pronouns.admin.settings.prefix_help'),
    }))
    .setting(() => ({
      setting: 'datlechin-pronouns.icon',
      type: 'boolean',
      label: app.translator.trans('datlechin-pronouns.admin.settings.icon_label'),
      help: app.translator.trans('datlechin-pronouns.admin.settings.icon_help'),
    })),
];
