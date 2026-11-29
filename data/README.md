# Nigerian states and local government areas

`states-localgovts.json` is the location dataset supplied for this project. It is stored locally so the registration form does not depend on an external API.

The JSON structure is:

- `states`: array of state/FCT records
- `state`: state or FCT display name
- `local`: array of local government area names belonging to that state

The application uses this same file in the browser to populate the dropdowns and on the server to validate the submitted state/LGA combination. The expected dataset contains 37 state/FCT entries and 774 LGAs.
