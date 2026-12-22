import app from 'flarum/forum/app';
import FormModal, { type IFormModalAttrs } from 'flarum/common/components/FormModal';
import Button from 'flarum/common/components/Button';
import Form from 'flarum/common/components/Form';
import Stream from 'flarum/common/utils/Stream';
import type Mithril from 'mithril';

export const MAX_LENGTH = 20;

export default class PronounsModal<CustomAttrs extends IFormModalAttrs = IFormModalAttrs> extends FormModal<CustomAttrs> {
  protected pronouns!: Stream<string>;

  oninit(vnode: Mithril.Vnode<CustomAttrs, this>) {
    super.oninit(vnode);

    this.pronouns = Stream(app.session.user!.pronouns() || '');
  }

  className() {
    return 'PronounsModal Modal--small';
  }

  title() {
    return app.translator.trans('datlechin-pronouns.forum.change_pronouns.title');
  }

  content() {
    return (
      <div className="Modal-body">
        <Form className="Form--centered">
          <div className="Form-group">
            <label className="sr-only" for="PronounsModal-pronouns">
              {app.translator.trans('datlechin-pronouns.forum.change_pronouns.pronouns_label')}
            </label>
            <input
              id="PronounsModal-pronouns"
              className="FormControl"
              name="pronouns"
              type="text"
              autocomplete="off"
              maxlength={MAX_LENGTH}
              bidi={this.pronouns}
              disabled={this.loading}
            />
            <div className="helpText">
              {app.translator.trans('datlechin-pronouns.forum.change_pronouns.help', {
                a: <a href="https://www.mypronouns.org/what-and-why" target="_blank" rel="noopener noreferrer" />,
              })}
            </div>
          </div>
          <div className="Form-group Form-controls">
            <Button className="Button Button--primary Button--block" type="submit" loading={this.loading}>
              {app.translator.trans('datlechin-pronouns.forum.change_pronouns.submit_button')}
            </Button>
          </div>
        </Form>
      </div>
    );
  }

  onsubmit(e: SubmitEvent): Promise<void> | void {
    e.preventDefault();

    const user = app.session.user!;
    const pronouns = this.pronouns().trim();

    if (pronouns === (user.pronouns() || '')) {
      this.hide();

      return;
    }

    this.loading = true;

    return user.save({ pronouns: pronouns || null }, { errorHandler: this.onerror.bind(this) }).then(
      () => this.hide(),
      () => {
        this.loading = false;
        m.redraw();
      }
    );
  }
}
