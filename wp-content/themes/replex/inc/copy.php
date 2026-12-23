<?php
/**
 * Text used by the designed sections. Longer pages (Help, Offline AI, Press kit)
 * and blog posts are ordinary WordPress content, first filled from inc/content.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

/** Headings and intros that a child theme can reword with the replex_copy filter. */
function replex_copy( $key ) {
	$copy = array(
		'toolbox'     => __( 'Everything in the box', 'replex' ),
		'promises'    => __( 'Your files stay put.', 'replex' ),
		'promises_in' => __( 'Your PDFs are opened, edited and saved on your phone. We never get to see them, and we’d like to keep it that way.', 'replex' ),
		'faq'         => __( 'Quick answers', 'replex' ),
		'latest'      => __( 'Fresh from the blog', 'replex' ),
		'values'      => __( 'How we make things', 'replex' ),
		'help'        => __( 'Need a hand?', 'replex' ),
		'help_in'     => __( 'Answers about Real PDF Reader, from the first tap to the odd hiccup.', 'replex' ),
		'ai'          => __( 'Meet the robot in your pocket.', 'replex' ),
		'ai_in'       => __( 'The AI in Real PDF Reader lives on your phone. It reads your documents there, even in flight mode.', 'replex' ),
		'press'       => __( 'Press kit', 'replex' ),
		'press_in'    => __( 'Logos, screenshots and the short version of who we are. Help yourself.', 'replex' ),
		'before'      => __( 'Before you write', 'replex' ),
	);
	return apply_filters( 'replex_copy', $copy[ $key ], $key );
}

/** Every tool in the app, by what you want to do. */
function replex_toolbox() {
	return array(
		__( 'Read', 'replex' )           => array( __( 'Search the text', 'replex' ), __( 'Bookmarks', 'replex' ), __( 'Recent files', 'replex' ), __( 'Saved files', 'replex' ), __( 'Dark mode', 'replex' ), __( 'Sharp zoom', 'replex' ) ),
		__( 'Mark up', 'replex' )        => array( __( 'Highlight', 'replex' ), __( 'Underline', 'replex' ), __( 'Strike out', 'replex' ), __( 'Notes', 'replex' ), __( 'Text', 'replex' ), __( 'Stamps', 'replex' ), __( 'Drawing', 'replex' ), __( 'Eraser', 'replex' ), __( 'Signature', 'replex' ) ),
		__( 'Organize', 'replex' )       => array( __( 'Merge files', 'replex' ), __( 'Split a file', 'replex' ), __( 'Photos to PDF', 'replex' ), __( 'Browse folders', 'replex' ) ),
		__( 'Lock and send', 'replex' )  => array( __( 'Add a password', 'replex' ), __( 'Remove a password', 'replex' ), __( 'Print', 'replex' ), __( 'Share', 'replex' ) ),
		__( 'Ask the AI', 'replex' )     => array( __( 'Summarize', 'replex' ), __( 'Ask a question', 'replex' ), __( 'Suggest highlights', 'replex' ), __( 'Rewrite', 'replex' ), __( 'Shorten', 'replex' ), __( 'Change the tone', 'replex' ), __( 'Fix grammar', 'replex' ), __( 'Translate', 'replex' ) ),
	);
}

/** What the privacy policy promises, in short. */
function replex_promises() {
	return array(
		array( __( 'No uploads', 'replex' ), __( 'A file leaves your phone only when you share it yourself.', 'replex' ) ),
		array( __( 'No account', 'replex' ), __( 'There is nothing to sign up for. Install it and open a file.', 'replex' ) ),
		array( __( 'Offline AI', 'replex' ), __( 'Your documents and questions are not sent to any AI service.', 'replex' ) ),
		array( __( 'You decide', 'replex' ), __( 'The app asks before sending usage data or crash reports, and you can change your mind at any time.', 'replex' ) ),
	);
}

/** Who the app is for. */
function replex_uses() {
	return array(
		array( __( 'Studying', 'replex' ), __( 'Highlight the reading list, ask about the hard paragraph and bookmark the page you’ll be quizzed on.', 'replex' ) ),
		array( __( 'Working together', 'replex' ), __( 'Get the gist of a report before the meeting, leave notes on it and send back a signed copy.', 'replex' ) ),
		array( __( 'Running your life', 'replex' ), __( 'Leases, tickets, receipts and forms. Merge them, lock them and find them again.', 'replex' ) ),
	);
}

/** What guides the company's work. */
function replex_values() {
	return array(
		array( __( 'One job, done properly', 'replex' ), __( 'An app should be great at the thing you installed it for. Anything extra has to earn its place.', 'replex' ) ),
		array( __( 'Your phone can do the work', 'replex' ), __( 'If a task can run on your phone, that’s where we run it. It’s why the AI in Real PDF Reader works offline.', 'replex' ) ),
		array( __( 'Ask first', 'replex' ), __( 'No account and no sign-up. We ask before collecting any usage data, and “no thanks” is a fine answer.', 'replex' ) ),
		array( __( 'You get the last word', 'replex' ), __( 'When the AI suggests an edit, you see it and approve it before your document changes.', 'replex' ) ),
		array( __( 'Made for more people', 'replex' ), __( 'Real PDF Reader speaks 24 languages, and its screen reader labels are translated too.', 'replex' ) ),
	);
}

/** The questions asked most, with a link to the Help page for the rest. */
function replex_quick_faq() {
	return array(
		array( __( 'Do you upload my PDFs?', 'replex' ), __( 'No. Your files are opened, edited and saved on your phone. They leave it only when you share them.', 'replex' ) ),
		array( __( 'Do I need an account?', 'replex' ), __( 'No. Install the app, open a file and start.', 'replex' ) ),
		array( __( 'Does the AI work without internet?', 'replex' ), __( 'Yes. You download an AI model once, and after that it runs on your phone with no connection.', 'replex' ) ),
		array( __( 'Can I sign documents with it?', 'replex' ), __( 'Yes. Draw your signature with a finger, place it on the page and save. The app keeps it for next time.', 'replex' ) ),
		array( __( 'Which languages does it speak?', 'replex' ), __( '24, including English, Spanish, French, German, Arabic, Urdu, Hindi, Persian, Chinese and Japanese.', 'replex' ) ),
	);
}

/** The screenshots on the Offline AI page. */
function replex_ai_tour() {
	return array(
		array( '02-summarize', __( 'Get the short version', 'replex' ), __( 'Tap Summarize and a long report becomes a list of key points. Copy it, share it, or save it as a note in the PDF.', 'replex' ) ),
		array( '03-ask', __( 'Ask it something', 'replex' ), __( 'Type a question, or say it out loud. The answer comes from the document you have open, along with the reason behind it.', 'replex' ) ),
		array( '04-edit-with-ai', __( 'Let it mark the good parts', 'replex' ), __( 'The AI suggests highlights, notes and rewrites. You see each one first and approve the ones you like.', 'replex' ) ),
		array( '05-rewrite-translate', __( 'Fix a sentence', 'replex' ), __( 'Select some text to make it shorter, friendlier or more formal, correct the grammar, or translate it.', 'replex' ) ),
	);
}
