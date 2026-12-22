import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import Icon from 'flarum/common/components/Icon';
import UserCard from 'flarum/forum/components/UserCard';
import Stream from 'flarum/common/utils/Stream';
import type EditUserModal from 'flarum/common/components/EditUserModal';
import type SettingsPage from 'flarum/forum/components/SettingsPage';
import type Mithril from 'mithril';
import PronounsModal, { MAX_LENGTH } from './components/PronounsModal';

export { default as extend } from './extend';

type EditUserModalWithPronouns = EditUserModal & { pronouns: Stream<string> };

app.initializers.add('datlechin-pronouns', () => {
  extend(UserCard.prototype, 'infoItems', function (items) {
    const pronouns = this.attrs.user.pronouns();

    if (!pronouns) return;

    const text = app.forum.attribute<string | null>('pronounsPrefix');
    let prefix: Mithril.Children = null;

    if (app.forum.attribute<boolean>('pronounsIcon')) {
      prefix = [<Icon name="fas fa-chess-queen" />, ' '];
    } else if (text) {
      prefix = `${text} `;
    }

    items.add(
      'pronouns',
      <span className="UserCard-personalPronouns">
        {prefix}
        {pronouns}
      </span>,
      10
    );
  });

  extend<SettingsPage, 'accountItems'>('flarum/forum/components/SettingsPage', 'accountItems', function (items) {
    items.add(
      'changePronouns',
      <Button className="Button" onclick={() => app.modal.show(PronounsModal)}>
        {app.translator.trans('datlechin-pronouns.forum.settings.change_pronouns_button')}
      </Button>
    );
  });

  extend<EditUserModalWithPronouns, 'oninit'>('flarum/common/components/EditUserModal', 'oninit', function () {
    this.pronouns = Stream(this.attrs.user.pronouns() || '');
  });

  extend<EditUserModalWithPronouns, 'fields'>('flarum/common/components/EditUserModal', 'fields', function (items) {
    if (!this.attrs.user.canEdit()) return;

    items.add(
      'pronouns',
      <div className="Form-group">
        <label for="EditUserModal-pronouns">{app.translator.trans('datlechin-pronouns.forum.edit_user.pronouns_heading')}</label>
        <input id="EditUserModal-pronouns" className="FormControl" name="pronouns" maxlength={MAX_LENGTH} bidi={this.pronouns} />
      </div>,
      35
    );
  });

  extend<EditUserModalWithPronouns, 'data'>('flarum/common/components/EditUserModal', 'data', function (data) {
    if (!this.attrs.user.canEdit()) return;

    const pronouns = this.pronouns().trim();

    if (pronouns !== (this.attrs.user.pronouns() || '')) {
      data.pronouns = pronouns || null;
    }
  });
});
