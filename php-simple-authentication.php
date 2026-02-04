 
 <?php
/**
 * A way of simple authentication for a given user or simple password.
 */

/**
 * Checks against an array of authenticated users. When a valid user is found, that user's
 * information is set as readonly properties.
 */
class Php_Simple_Authentication {

	/**
	 * Flag if the user is authenticated. Will be TRUE for a successfully authenticated user.
	 *
	 * @var bool
	 */
	public readonly bool $authenticated;

	/**
	 * Details of the authenticated user.
	 *
	 * @var string
	 */
	public readonly array $user;







	/**
	 * Constructor for the class.
	 *
	 * @param array<int, array{username: string, password: string, privs: string}> $users Preconfigured usernames and passwords.
	 */
	public function __construct( array $config ) {

		$this->set_user( $config['users'] );
		$this->set_authenticated();

	}







	/**
	 * Checks if a used has been set and sets $this->authenticated.
	 *
	 * @return void
	 */
	private function set_authenticated() {

		// Default to false.
		$authenticated = false;

		// Check if a valid user has been set.
		if ( ! empty( $this->user ) ) {

			$authenticated = true;

		}

		$this->authenticated = $authenticated;
	}






	/**
	 * Set the current user type based on the current authenticated user.
	 *
	 * @param array $users The configuration for users.
	 *
	 * @return void
	 */
	private function set_user( array $users ) {

		// Loop over each configured user type.
		foreach ( $users as $user ) {

			if ( isset( $_GET ) && array_key_exists( 'password', $_GET ) && in_array( $_GET['password'], $user ) ) {

				$this->user = $user;
				break;

			}
		}
	}
}
