/**
 * The Arden — block editor registration (no build step).
 *
 * Registers the theme's dynamic blocks in the editor. Each block previews via
 * ServerSideRender (the canvas shows the real PHP-rendered design) and is edited
 * through Inspector (sidebar) controls. The blocks are also registered server-side
 * from their block.json via register_block_type(); this file supplies the editor
 * `edit` UI that block.json alone cannot.
 */
( function ( wp ) {
	'use strict';

	var el                = wp.element.createElement;
	var Fragment          = wp.element.Fragment;
	var __                = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var TextControl       = wp.components.TextControl;
	var TextareaControl   = wp.components.TextareaControl;
	var ServerSideRender  = wp.serverSideRender;

	/* ---- small control helpers ------------------------------------------- */

	function setter( props, attr ) {
		return function ( v ) {
			var o = {};
			o[ attr ] = v;
			props.setAttributes( o );
		};
	}

	function text( props, attr, label, help ) {
		return el( TextControl, {
			key: attr,
			label: label,
			help: help || undefined,
			value: props.attributes[ attr ] || '',
			onChange: setter( props, attr )
		} );
	}

	function area( props, attr, label, help ) {
		return el( TextareaControl, {
			key: attr,
			label: label,
			help: help || undefined,
			value: props.attributes[ attr ] || '',
			onChange: setter( props, attr )
		} );
	}

	function registerDynamic( name, panels ) {
		registerBlockType( name, {
			edit: function ( props ) {
				var blockProps = useBlockProps();
				return el( Fragment, {}, [
					el( InspectorControls, { key: 'inspector' }, panels( props ) ),
					el( 'div', blockProps,
						el( ServerSideRender, {
							key: 'ssr',
							block: name,
							attributes: props.attributes
						} )
					)
				] );
			},
			save: function () { return null; }
		} );
	}

	var copyRule = __( 'Say "active adult rental community". Never "senior", "elderly" or "retirement", and no age claims.', 'arden-franklin' );

	/* ---- hero ------------------------------------------------------------- */

	registerDynamic( 'arden/splash-hero', function ( props ) {
		return [
			el( PanelBody, { key: 'lines', title: __( 'Hero Lines', 'arden-franklin' ), initialOpen: true }, [
				text( props, 'kicker', __( 'Line above the logo', 'arden-franklin' ) ),
				text( props, 'community', __( 'Line under the logo', 'arden-franklin' ), copyRule ),
				area( props, 'tagline', __( 'Tagline', 'arden-franklin' ) )
			] ),
			el( PanelBody, { key: 'buttons', title: __( 'Buttons', 'arden-franklin' ), initialOpen: false }, [
				text( props, 'primaryLabel', __( 'Main button label', 'arden-franklin' ), __( 'Blank hides the button.', 'arden-franklin' ) ),
				text( props, 'primaryUrl', __( 'Main button link', 'arden-franklin' ) ),
				text( props, 'secondaryLabel', __( 'Second button label', 'arden-franklin' ), __( 'Blank hides the button.', 'arden-franklin' ) ),
				text( props, 'secondaryUrl', __( 'Second button link', 'arden-franklin' ) ),
				text( props, 'scrollLabel', __( 'Scroll cue', 'arden-franklin' ), __( 'The small word at the bottom of the hero. Blank hides it.', 'arden-franklin' ) )
			] )
		];
	} );

	/* ---- the setting's three places --------------------------------------- */

	registerDynamic( 'arden/splash-places', function ( props ) {
		return [ 1, 2, 3 ].map( function ( n ) {
			return el( PanelBody, { key: 'p' + n, title: __( 'Place', 'arden-franklin' ) + ' ' + n, initialOpen: 1 === n }, [
				text( props, 'place' + n + 'Name', __( 'Name', 'arden-franklin' ) ),
				area( props, 'place' + n + 'Text', __( 'Description', 'arden-franklin' ) )
			] );
		} );
	} );

	/* ---- interest-list form ----------------------------------------------- */

	registerDynamic( 'arden/interest-form', function ( props ) {
		return [
			el( PanelBody, { key: 'delivery', title: __( 'Where Submissions Go', 'arden-franklin' ), initialOpen: true }, [
				text( props, 'recipientEmail', __( 'Email submissions to', 'arden-franklin' ), __( 'Blank = thearden@spgnj.com. Every submission is also saved under Leads, and the visitor gets the thank-you email.', 'arden-franklin' ) )
			] ),
			el( PanelBody, { key: 'copy', title: __( 'Form Text', 'arden-franklin' ), initialOpen: false }, [
				text( props, 'title', __( 'Title', 'arden-franklin' ) ),
				text( props, 'intro', __( 'Line under the title', 'arden-franklin' ) ),
				text( props, 'buttonLabel', __( 'Button label', 'arden-franklin' ) ),
				area( props, 'finePrint', __( 'Fine print', 'arden-franklin' ) )
			] ),
			el( PanelBody, { key: 'thanks', title: __( 'After Submitting', 'arden-franklin' ), initialOpen: false }, [
				text( props, 'successHeading', __( 'Heading', 'arden-franklin' ), __( 'The visitor\'s first name is added after it.', 'arden-franklin' ) ),
				area( props, 'successText', __( 'Message', 'arden-franklin' ) )
			] )
		];
	} );

}( window.wp ) );
