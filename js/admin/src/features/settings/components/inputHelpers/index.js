function ApiUrlHelper(){
    return (
        <>
            <h3>Help for field Api URL</h3>
            <p>Taleo Business Edition customers can be accessed via different endpoint URL’s.</p>
            <p>To find a customer’s endpoint, you will need to use the dispatcher service.</p>
            <p>Please note that customer’s can be moved at any given time, as such continuous querying for a customer’s endpoint is recommended. </p>
        </>
    )
}

function ApiOrgCodeHelper(){
    return (
        <>
            <h3>Help for field API Organization Code</h3>
            <p>Unique Taleo Business Edition company instance, referred to as a company code.</p>
        </>
    )
}

function ApiUsernameHelper(){
    return (
        <>
            <h3>Help for field API Username</h3>
            <p>Unique username of a Taleo Business Edition user.</p>
            <p><strong>Please Note</strong>, this user must be an <strong>Administrator</strong>.</p>
        </>
    )
}

function ApiPasswordHelper(){
    return (
        <>
            <h3>Help for field API Password</h3>
            <p>User’s unique password.</p>
        </>
    )
}

function ApiCwsHelper(){
    return (
        <>
            <h3>Help for field API CWS(Careers Web Site ID)</h3>
            <p>The Poster REST API Resource allows the customers to discover the current status of the Postings for a Requisition.</p>
            <p>For example, on which Career Websites a Requisition is currently posted, if a requisition is currently posted to a particular CWS or when it is scheduled to be delisted.</p>
        </>
    )
}

export {
    ApiUrlHelper,
    ApiOrgCodeHelper,
    ApiUsernameHelper,
    ApiPasswordHelper,
    ApiCwsHelper
}
